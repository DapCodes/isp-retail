<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\CustomerService;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Radacct;
use App\Models\Radcheck;
use App\Models\Radreply;
use App\Models\Radusergroup;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BillingService
{
    /**
     * Handle all post-payment-success side effects:
     *   1. Mark invoice as paid
     *   2. Re-activate suspended customer services
     *   3. Extend due_date by +1 month from current due_date
     *   4. Sync FreeRADIUS credentials back
     *   5. Set customer.status = active
     */
    public function handleSuccessfulPayment(Payment $payment): void
    {
        $payment->load(['invoice.customer.services.package']);

        $invoice = $payment->invoice;

        if (! $invoice) {
            Log::warning('[BillingService] Payment #' . $payment->id . ' has no linked invoice.');
            return;
        }

        DB::transaction(function () use ($invoice) {
            // 1. Mark invoice as paid
            $invoice->update(['status' => 'paid']);

            $customer = $invoice->customer;
            if (! $customer) {
                return;
            }

            // 2. Re-activate each service that is suspended (not terminated)
            foreach ($customer->services as $service) {
                if ($service->service_status === 'terminated') {
                    continue; // Never auto-unsuspend terminated services
                }

                // 3. Extend due_date by 1 month from the existing due_date
                $currentDue = $service->due_date instanceof Carbon
                    ? $service->due_date
                    : Carbon::parse($service->due_date);

                $newDue = $currentDue->isPast()
                    ? now()->addMonth()       // if already past, start from today + 1 month
                    : $currentDue->addMonth(); // otherwise roll forward from current due_date

                $service->update([
                    'service_status' => 'active',
                    'due_date'       => $newDue->toDateString(),
                ]);

                // 4. Sync FreeRADIUS credentials (restore radcheck, radreply, radusergroup)
                $this->syncRadiusForActiveService($service);
            }

            // 5. Set customer status to active
            $customer->update(['status' => 'active']);
        });
    }

    /**
     * Restore FreeRADIUS credentials for an active service.
     * Called both from auto-unsuspend and manual activate flows.
     */
    public function syncRadiusForActiveService(CustomerService $service): void
    {
        $package = $service->package;

        // Wipe stale entries to avoid duplicates
        Radcheck::where('username', $service->username)->delete();
        Radreply::where('username', $service->username)->delete();
        Radusergroup::where('username', $service->username)->delete();

        // Cleartext-Password check
        Radcheck::create([
            'username'  => $service->username,
            'attribute' => 'Cleartext-Password',
            'op'        => '==',
            'value'     => $service->password,
        ]);

        if ($package) {
            // Speed rate-limit reply
            Radreply::create([
                'username'  => $service->username,
                'attribute' => 'Mikrotik-Rate-Limit',
                'op'        => '=',
                'value'     => $package->download_speed . 'M/' . $package->upload_speed . 'M',
            ]);

            // Group membership for profile
            if ($package->radius_profile) {
                Radusergroup::create([
                    'username'  => $service->username,
                    'groupname' => $package->radius_profile,
                    'priority'  => 1,
                ]);
            }
        }
    }

    /**
     * Suspend a service by removing FreeRADIUS group membership
     * (keeps radcheck so username/password data is preserved)
     * and terminating any active PPPoE sessions.
     */
    public function suspendService(CustomerService $service, string $cause = 'Overdue'): void
    {
        // Update service status
        $service->update(['service_status' => 'suspended']);

        // Remove group membership → FreeRADIUS rejects the user via group lookup
        // We KEEP radcheck (password) so data is not lost
        Radreply::where('username', $service->username)->delete();
        Radusergroup::where('username', $service->username)->delete();

        // Terminate live PPPoE sessions
        Radacct::where('username', $service->username)
            ->whereNull('acctstoptime')
            ->update([
                'acctstoptime'       => now(),
                'acctterminatecause' => $cause,
            ]);
    }
}
