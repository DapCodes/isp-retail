<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\TicketSupport;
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
            'unpaid_invoices' => Invoice::whereIn('status', ['unpaid', 'overdue'])->count(),
            'revenue_this_month' => Invoice::where('status', 'paid')
                ->whereMonth('updated_at', now()->month)
                ->sum('amount'),
            'open_tickets' => TicketSupport::where('status', '!=', 'closed')->count(),
        ];

        return view('dashboard', $data);
    }
}
