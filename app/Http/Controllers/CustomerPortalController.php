<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerPortalController extends Controller
{
    public function dashboard()
    {
        $customer = Auth::user()->customer;

        return view('portal.dashboard', compact('customer'));
    }

    public function invoices()
    {
        $customer = Auth::user()->customer;
        $invoices = $customer ? $customer->invoices()->latest()->paginate(15) : collect();

        return view('portal.invoices', compact('invoices'));
    }

    public function tickets()
    {
        $customer = Auth::user()->customer;
        $tickets = $customer ? $customer->tickets()->latest()->get() : collect();

        return view('portal.tickets', compact('tickets'));
    }

    public function storeTicket(Request $request)
    {
        $customer = Auth::user()->customer;

        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high',
        ]);

        $customer->tickets()->create(array_merge($validated, ['status' => 'open']));

        return redirect()->route('portal.tickets')->with('success', 'Tiket gangguan berhasil dikirim.');
    }
}
