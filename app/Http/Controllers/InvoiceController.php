<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Services\BillingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Config as MidtransConfig;
use Midtrans\Transaction as MidtransTransaction;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('customer')->latest()->paginate(15);

        return view('invoices.index', compact('invoices'));
    }

    public function reminder()
    {
        $invoices = Invoice::with('customer')
            ->where('status', 'unpaid')
            ->where('due_date', '<=', now()->addDays(3)->toDateString())
            ->latest()
            ->paginate(15);

        return view('invoices.reminder', compact('invoices'));
    }

    public function overdue()
    {
        $invoices = Invoice::with('customer')
            ->where('status', 'overdue')
            ->latest()
            ->paginate(15);

        return view('invoices.overdue', compact('invoices'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();

        return view('invoices.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_number' => 'required|string|unique:invoices,invoice_number',
            'customer_id' => 'required|exists:customers,id',
            'billing_period' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
            'status' => 'required|in:draft,unpaid,paid,overdue,cancelled',
        ]);

        Invoice::create($validated);

        return redirect()->route('invoices.index')->with('success', 'Invoice berhasil dibuat.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('customer', 'items', 'payments');

        // Check if invoice is unpaid/overdue and has a pending Midtrans payment
        if (in_array($invoice->status, ['unpaid', 'overdue'])) {
            $pendingPayment = $invoice->payments
                ->where('payment_gateway', 'midtrans')
                ->where('status', 'pending')
                ->first();

            if ($pendingPayment && $pendingPayment->transaction_id) {
                try {
                    // Configure Midtrans
                    MidtransConfig::$serverKey = config('midtrans.server_key');
                    MidtransConfig::$isProduction = config('midtrans.is_production');

                    // Check status from Midtrans API using the order_id stored in transaction_id
                    $statusResponse = MidtransTransaction::status($pendingPayment->transaction_id);

                    if (isset($statusResponse->transaction_status)) {
                        $transactionStatus = $statusResponse->transaction_status;
                        $fraudStatus = $statusResponse->fraud_status ?? null;

                        $status = match (true) {
                            in_array($transactionStatus, ['settlement', 'capture']) && $fraudStatus !== 'deny'
                                => 'success',
                            $transactionStatus === 'pending'
                                => 'pending',
                            default
                                => 'failed',
                        };

                        if ($status !== 'pending') {
                            DB::transaction(function () use ($invoice, $pendingPayment, $status, $statusResponse) {
                                $pendingPayment->update([
                                    'status' => $status,
                                    'transaction_id' => $statusResponse->transaction_id ?? $pendingPayment->transaction_id,
                                    'paid_at' => $status === 'success' ? now() : null,
                                ]);

                                if ($status === 'success') {
                                    $billingService = app(BillingService::class);
                                    $billingService->handleSuccessfulPayment($pendingPayment);
                                }
                            });

                            // Reload relations to reflect updated status in the view
                            $invoice->load('customer', 'items', 'payments');
                        }
                    }
                } catch (\Throwable $e) {
                    Log::warning('[InvoiceController] Failed to auto-check Midtrans status: ' . $e->getMessage());
                }
            }
        }

        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $customers = Customer::orderBy('name')->get();

        return view('invoices.create', compact('invoice', 'customers'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'billing_period' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
            'status' => 'required|in:draft,unpaid,paid,overdue,cancelled',
        ]);

        $invoice->update($validated);

        return redirect()->route('invoices.index')->with('success', 'Invoice berhasil diperbarui.');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();

        return redirect()->route('invoices.index')->with('success', 'Invoice berhasil dihapus.');
    }
}
