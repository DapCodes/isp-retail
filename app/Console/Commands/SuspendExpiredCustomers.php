<?php

namespace App\Console\Commands;

use App\Models\Customer;
use App\Models\CustomerService;
use App\Models\Invoice;
use App\Services\BillingService;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SuspendExpiredCustomers extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'billing:suspend-expired
                            {--dry-run : Preview which services would be suspended without making changes}';

    /**
     * The console command description.
     */
    protected $description = 'Suspend customers whose services have expired and remain unpaid.';

    public function __construct(private BillingService $billingService)
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * Logic:
     *   customer_services.due_date < today
     *   AND customer_services.service_status = 'active'
     *   AND the customer has at least one invoice with status IN ('unpaid', 'overdue')
     */
    public function handle(): int
    {
        $isDryRun = $this->option('dry-run');
        $today    = Carbon::today();

        $this->info('[' . now()->toDateTimeString() . '] Running billing:suspend-expired' . ($isDryRun ? ' (DRY RUN)' : ''));

        // Find all active services that are past their due_date
        $expiredServices = CustomerService::with(['customer', 'package'])
            ->where('service_status', 'active')
            ->where('due_date', '<', $today->toDateString())
            ->get();

        if ($expiredServices->isEmpty()) {
            $this->info('No expired active services found. Nothing to suspend.');
            return Command::SUCCESS;
        }

        $suspended = 0;

        foreach ($expiredServices as $service) {
            $customer = $service->customer;

            if (! $customer) {
                continue;
            }

            // Check if the customer has any unpaid or overdue invoices
            $hasUnpaidInvoice = Invoice::where('customer_id', $customer->id)
                ->whereIn('status', ['unpaid', 'overdue'])
                ->exists();

            if (! $hasUnpaidInvoice) {
                // Service is past due but invoice is paid — skip (probably data entry issue)
                $this->line("  SKIP  [{$service->username}] No unpaid invoice found for customer #{$customer->id}.");
                continue;
            }

            $this->line("  SUSPEND [{$service->username}] due_date={$service->due_date} customer={$customer->name}");

            if (! $isDryRun) {
                DB::transaction(function () use ($service, $customer) {
                    // Suspend the service (keeps radcheck, removes radusergroup/radreply)
                    $this->billingService->suspendService($service, 'Overdue');

                    // Mark linked unpaid invoices as 'overdue'
                    Invoice::where('customer_id', $customer->id)
                        ->where('status', 'unpaid')
                        ->where('due_date', '<', now()->toDateString())
                        ->update(['status' => 'overdue']);

                    // If ALL services are now suspended/terminated → suspend customer record too
                    $allSuspended = $customer->fresh()->services()
                        ->where('service_status', 'active')
                        ->doesntExist();

                    if ($allSuspended) {
                        $customer->update(['status' => 'suspended']);
                    }
                });

                $suspended++;
                Log::info('[SuspendExpiredCustomers] Suspended service', [
                    'username'    => $service->username,
                    'customer_id' => $customer->id,
                    'due_date'    => $service->due_date,
                ]);
            }
        }

        $this->info(
            ($isDryRun ? '[DRY RUN] Would suspend' : 'Suspended') .
            " {$suspended} service(s)."
        );

        return Command::SUCCESS;
    }
}
