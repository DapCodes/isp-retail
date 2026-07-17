<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerService;
use App\Models\InternetPackage;
use App\Models\Radcheck;
use App\Models\Radreply;
use App\Models\Radusergroup;
use App\Models\Radacct;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class CustomerServiceController extends Controller
{
    public function index()
    {
        $services = CustomerService::with(['customer', 'package'])->latest()->paginate(15);

        return view('services.index', compact('services'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $packages = InternetPackage::orderBy('package_name')->get();

        return view('services.create', compact('customers', 'packages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'package_id' => 'required|exists:internet_packages,id',
            'username' => 'required|string|unique:customer_services,username|max:255',
            'password' => 'required|string|min:4|max:255',
            'service_status' => 'required|in:active,suspended,terminated',
            'start_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        DB::transaction(function () use ($validated) {
            $service = CustomerService::create($validated);

            // Sync to FreeRADIUS if active
            if ($service->service_status === 'active') {
                $package = InternetPackage::find($service->package_id);

                Radcheck::create([
                    'username' => $service->username,
                    'attribute' => 'Cleartext-Password',
                    'op' => '==',
                    'value' => $service->password,
                ]);

                if ($package) {
                    Radreply::create([
                        'username' => $service->username,
                        'attribute' => 'Mikrotik-Rate-Limit',
                        'op' => '=',
                        'value' => $package->download_speed . 'M/' . $package->upload_speed . 'M',
                    ]);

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

        return redirect()->route('services.index')->with('success', 'Layanan internet berhasil didaftarkan.');
    }

    public function edit(CustomerService $service)
    {
        $customers = Customer::orderBy('name')->get();
        $packages = InternetPackage::orderBy('package_name')->get();

        return view('services.edit', compact('service', 'customers', 'packages'));
    }

    public function update(Request $request, CustomerService $service)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'package_id' => 'required|exists:internet_packages,id',
            'username' => 'required|string|max:255|unique:customer_services,username,' . $service->id,
            'password' => 'required|string|min:4|max:255',
            'service_status' => 'required|in:active,suspended,terminated',
            'start_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        DB::transaction(function () use ($service, $validated) {
            $oldUsername = $service->username;
            $service->update($validated);

            // Clear old FreeRADIUS details
            Radcheck::where('username', $oldUsername)->delete();
            Radreply::where('username', $oldUsername)->delete();
            Radusergroup::where('username', $oldUsername)->delete();

            // Re-sync with FreeRADIUS
            if ($service->service_status === 'active') {
                $package = InternetPackage::find($service->package_id);

                Radcheck::create([
                    'username' => $service->username,
                    'attribute' => 'Cleartext-Password',
                    'op' => '==',
                    'value' => $service->password,
                ]);

                if ($package) {
                    Radreply::create([
                        'username' => $service->username,
                        'attribute' => 'Mikrotik-Rate-Limit',
                        'op' => '=',
                        'value' => $package->download_speed . 'M/' . $package->upload_speed . 'M',
                    ]);

                    if ($package->radius_profile) {
                        Radusergroup::create([
                            'username' => $service->username,
                            'groupname' => $package->radius_profile,
                            'priority' => 1,
                        ]);
                    }
                }
            } else {
                // Terminate any active sessions immediately if status changed from active to something else
                Radacct::where('username', $oldUsername)
                    ->whereNull('acctstoptime')
                    ->update([
                        'acctstoptime' => now(),
                        'acctterminatecause' => ucfirst($service->service_status),
                    ]);
            }
        });

        return redirect()->route('services.index')->with('success', 'Layanan internet berhasil diperbarui.');
    }

    public function destroy(CustomerService $service)
    {
        DB::transaction(function () use ($service) {
            $username = $service->username;
            $service->delete();

            // Delete FreeRADIUS credentials
            Radcheck::where('username', $username)->delete();
            Radreply::where('username', $username)->delete();
            Radusergroup::where('username', $username)->delete();

            // Terminate sessions
            Radacct::where('username', $username)
                ->whereNull('acctstoptime')
                ->update([
                    'acctstoptime' => now(),
                    'acctterminatecause' => 'Service-Deleted',
                ]);
        });

        return redirect()->route('services.index')->with('success', 'Layanan internet berhasil dihapus.');
    }
}
