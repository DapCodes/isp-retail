<?php

namespace App\Http\Controllers;

use App\Models\CustomerService;
use App\Models\Radacct;
use App\Models\Radpostauth;
use App\Models\Radgroupcheck;
use App\Models\Radgroupreply;
use App\Models\InternetPackage;
use Illuminate\Http\Request;

class RadiusController extends Controller
{
    public function accounts()
    {
        // Join with radcheck to verify passwords stored directly in RADIUS
        $accounts = CustomerService::with(['customer', 'package'])
            ->leftJoin('radcheck', function ($join) {
                $join->on('customer_services.username', '=', 'radcheck.username')
                     ->where('radcheck.attribute', '=', 'Cleartext-Password');
            })
            ->select('customer_services.*', 'radcheck.value as radius_password')
            ->latest('customer_services.created_at')
            ->paginate(15);

        return view('radius.accounts', compact('accounts'));
    }

    public function sessions()
    {
        // Get active online sessions (where acctstoptime IS NULL)
        $sessions = Radacct::whereNull('acctstoptime')
            ->latest('acctstarttime')
            ->paginate(15);

        return view('radius.sessions', compact('sessions'));
    }

    public function disconnectSession(Radacct $radacct)
    {
        // Disconnect session by setting acctstoptime
        $radacct->update([
            'acctstoptime' => now(),
            'acctterminatecause' => 'Admin-Reset',
        ]);

        return redirect()->back()->with('success', 'Sesi PPPoE untuk user "' . $radacct->username . '" berhasil diputus.');
    }

    public function logs()
    {
        // Paginated radpostauth logs (Accepted vs Rejected)
        $logs = Radpostauth::latest('authdate')->paginate(20);

        return view('radius.logs', compact('logs'));
    }

    public function history()
    {
        // Usage history (all closed sessions or general sessions)
        $history = Radacct::latest('acctstarttime')->paginate(15);

        return view('radius.history', compact('history'));
    }

    public function profiles()
    {
        // Load group check and reply settings
        $packages = InternetPackage::whereNotNull('radius_profile')->get();

        $groupChecks = Radgroupcheck::all()->groupBy('groupname');
        $groupReplies = Radgroupreply::all()->groupBy('groupname');

        return view('radius.profiles', compact('packages', 'groupChecks', 'groupReplies'));
    }
}
