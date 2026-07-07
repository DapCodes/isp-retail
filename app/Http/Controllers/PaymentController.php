<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('invoice.customer')->latest()->paginate(15);

        return view('payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        $payment->load('invoice.customer');

        return view('payments.show', compact('payment'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,success,failed',
        ]);

        $payment->update($validated);

        if ($validated['status'] === 'success') {
            $payment->invoice()->update(['status' => 'paid']);
        }

        return redirect()->route('payments.index')->with('success', 'Status pembayaran berhasil diperbarui.');
    }
}
