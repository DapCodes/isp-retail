<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Radacct;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = Auth::user();

        if ($user->hasRole('customer')) {
            return redirect()->route('portal.dashboard');
        }

        $data = [
            'total_customers' => Customer::count(),
            'active_customers' => Customer::where('status', 'active')->count(),
            'suspended_customers' => Customer::where('status', 'suspended')->count(),
            'unpaid_invoices' => Invoice::whereIn('status', ['unpaid', 'overdue'])->count(),
            'paid_invoices' => Invoice::where('status', 'paid')->count(),
            'revenue_this_month' => Payment::where('status', 'success')
                ->whereMonth('paid_at', now()->month)
                ->whereYear('paid_at', now()->year)
                ->sum('amount'),
            'online_sessions' => Radacct::whereNull('acctstoptime')
                ->latest('acctstarttime')
                ->get(),
        ];

        return view('dashboard', $data);
    }
}
