<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerService;
use App\Models\Radcheck;
use App\Models\Radreply;
use App\Models\Radusergroup;
use App\Models\Radacct;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::latest()->paginate(15);

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_code' => 'required|string|unique:customers,customer_code',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'status' => 'required|in:active,suspended,terminated',
        ]);

        Customer::create($validated);

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function show(Customer $customer)
    {
        // Load relationships
        $customer->load(['services.package', 'invoices' => function($q) {
            $q->latest();
        }]);

        // Get all invoice IDs to load payments
        $invoiceIds = $customer->invoices->pluck('id');
        $payments = \App\Models\Payment::whereIn('invoice_id', $invoiceIds)->latest('paid_at')->get();

        // Get online sessions matching customer service usernames
        $usernames = $customer->services->pluck('username');
        $onlineSessions = Radacct::whereIn('username', $usernames)
            ->whereNull('acctstoptime')
            ->latest('acctstarttime')
            ->get();

        return view('customers.show', compact('customer', 'payments', 'onlineSessions'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'customer_code' => 'required|string|unique:customers,customer_code,'.$customer->id,
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'status' => 'required|in:active,suspended,terminated',
        ]);

        $customer->update($validated);

        return redirect()->route('customers.index')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil dihapus.');
    }

    // List views for status lifecycle operations
    public function activationList()
    {
        $customers = Customer::whereIn('status', ['suspended', 'terminated'])
            ->latest()
            ->paginate(15);

        return view('customers.activation', compact('customers'));
    }

    public function suspendList()
    {
        $customers = Customer::where('status', 'active')
            ->latest()
            ->paginate(15);

        return view('customers.suspend', compact('customers'));
    }

    public function terminateList()
    {
        $customers = Customer::whereIn('status', ['active', 'suspended'])
            ->latest()
            ->paginate(15);

        return view('customers.terminate', compact('customers'));
    }

    // Actions for status lifecycle operations
    public function activate(Request $request, Customer $customer)
    {
        $activationDate = $request->input('activation_date', now()->toDateString());

        DB::transaction(function () use ($customer, $activationDate) {
            // Update customer
            $customer->update([
                'status' => 'active',
                'activation_date' => $customer->activation_date ?? $activationDate,
            ]);

            // Update associated services
            foreach ($customer->services as $service) {
                $service->update([
                    'service_status' => 'active',
                    'start_date' => $service->start_date ?? $activationDate,
                ]);

                // Sync with FreeRADIUS
                $package = $service->package;
                
                // Clear old FreeRADIUS entries to avoid duplicates
                Radcheck::where('username', $service->username)->delete();
                Radreply::where('username', $service->username)->delete();
                Radusergroup::where('username', $service->username)->delete();

                // Re-create check parameter (password)
                Radcheck::create([
                    'username' => $service->username,
                    'attribute' => 'Cleartext-Password',
                    'op' => '==',
                    'value' => $service->password,
                ]);

                // Re-create reply parameter (Rate limit)
                if ($package) {
                    Radreply::create([
                        'username' => $service->username,
                        'attribute' => 'Mikrotik-Rate-Limit',
                        'op' => '=',
                        'value' => $package->download_speed . 'M/' . $package->upload_speed . 'M',
                    ]);

                    // Map service user to package group profile
                    if ($package->radius_profile) {
                        Radusergroup::create([
                            'username' => $service->username,
                            'groupname' => $package->radius_profile,
                            'priority' => 1,
                        ]);
                    }
                }
            }
        });

        return redirect()->back()->with('success', 'Pelanggan "' . $customer->name . '" berhasil diaktivasi.');
    }

    public function suspendAction(Request $request, Customer $customer)
    {
        DB::transaction(function () use ($customer) {
            // Update customer status
            $customer->update(['status' => 'suspended']);

            // Update associated services
            foreach ($customer->services as $service) {
                $service->update(['service_status' => 'suspended']);

                // Delete FreeRADIUS records (rejecting the connection)
                Radcheck::where('username', $service->username)->delete();
                Radreply::where('username', $service->username)->delete();
                Radusergroup::where('username', $service->username)->delete();

                // Terminate any active PPPoE online sessions
                Radacct::where('username', $service->username)
                    ->whereNull('acctstoptime')
                    ->update([
                        'acctstoptime' => now(),
                        'acctterminatecause' => 'Suspended',
                    ]);
            }
        });

        return redirect()->back()->with('success', 'Pelanggan "' . $customer->name . '" berhasil ditangguhkan (Suspended).');
    }

    public function terminateAction(Request $request, Customer $customer)
    {
        DB::transaction(function () use ($customer) {
            // Update customer status
            $customer->update(['status' => 'terminated']);

            // Update associated services
            foreach ($customer->services as $service) {
                $service->update(['service_status' => 'terminated']);

                // Delete FreeRADIUS records
                Radcheck::where('username', $service->username)->delete();
                Radreply::where('username', $service->username)->delete();
                Radusergroup::where('username', $service->username)->delete();

                // Terminate any active PPPoE online sessions
                Radacct::where('username', $service->username)
                    ->whereNull('acctstoptime')
                    ->update([
                        'acctstoptime' => now(),
                        'acctterminatecause' => 'Terminated',
                    ]);
            }
        });

        return redirect()->back()->with('success', 'Pelanggan "' . $customer->name . '" berhasil diterminasi (Terminated).');
    }
}
