<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\TicketSupport;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = TicketSupport::with('customer')->latest()->paginate(15);

        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();

        return view('tickets.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high',
        ]);

        $validated['status'] = 'open';

        TicketSupport::create($validated);

        return redirect()->route('tickets.index')->with('success', 'Tiket berhasil dibuat.');
    }

    public function edit(TicketSupport $ticket)
    {
        return view('tickets.edit', compact('ticket'));
    }

    public function update(Request $request, TicketSupport $ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:open,in_progress,closed',
            'priority' => 'required|in:low,medium,high',
        ]);

        $ticket->update($validated);

        return redirect()->route('tickets.index')->with('success', 'Tiket berhasil diperbarui.');
    }
}
