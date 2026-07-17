<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Services\BillingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Midtrans\Config as MidtransConfig;
use Midtrans\Notification;
use Midtrans\Snap;

class MidtransController extends Controller
{
    public function __construct(private BillingService $billingService)
    {
        $this->configureMidtrans();
    }

    /**
     * Create a Midtrans Snap transaction and return the snap_token.
     * Called via AJAX from the invoice detail page.
     */
    public function createTransaction(Request $request, Invoice $invoice)
    {
        // Only allow payment for unpaid invoices
        if (! in_array($invoice->status, ['unpaid', 'overdue'])) {
            return response()->json(['error' => 'Invoice tidak bisa dibayar.'], 422);
        }

        $invoice->load('customer');

        $customer = $invoice->customer;

        $orderId = $invoice->invoice_number . '-' . time();

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => (int) $invoice->amount,
            ],
            'customer_details' => [
                'first_name' => $customer->name ?? 'Pelanggan',
                'email'      => $customer->email ?? 'noreply@isp.local',
                'phone'      => $customer->phone ?? '',
            ],
            'item_details' => [
                [
                    'id'       => $invoice->id,
                    'price'    => (int) $invoice->amount,
                    'quantity' => 1,
                    'name'     => 'Tagihan ' . $invoice->billing_period,
                ],
            ],
            'callbacks' => [
                'finish'  => route('invoices.show', $invoice->id),
                'error'   => route('invoices.show', $invoice->id),
                'pending' => route('invoices.show', $invoice->id),
            ],
        ];

        try {
            $transaction = Snap::createTransaction($params);
            $redirectUrl = $transaction->redirect_url;

            // Create or update a pending payment record
            $payment = Payment::updateOrCreate(
                [
                    'invoice_id'      => $invoice->id,
                    'payment_gateway' => 'midtrans',
                    'status'          => 'pending',
                ],
                [
                    'amount'         => $invoice->amount,
                    'transaction_id' => $orderId, // Store the custom order_id temporarily to allow checking status later
                ]
            );

            return response()->json([
                'redirect_url' => $redirectUrl,
                'payment_id'   => $payment->id,
            ]);
        } catch (\Throwable $e) {
            Log::error('[Midtrans] createTransaction error: ' . $e->getMessage());

            return response()->json(['error' => 'Gagal membuat transaksi: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Handle Midtrans server-to-server webhook callback.
     * This route must be exempt from CSRF verification.
     *
     * Status mapping:
     *   settlement / capture → success
     *   pending              → pending
     *   expire / cancel / deny → failed
     */
    public function callback(Request $request)
    {
        try {
            $notification = new Notification();

            $transactionStatus = $notification->transaction_status;
            $orderId           = $notification->order_id;
            $fraudStatus       = $notification->fraud_status ?? null;

            Log::info('[Midtrans] Callback received', [
                'order_id'           => $orderId,
                'transaction_status' => $transactionStatus,
                'fraud_status'       => $fraudStatus,
            ]);

            // Map Midtrans status → internal status
            $status = match (true) {
                in_array($transactionStatus, ['settlement', 'capture']) && $fraudStatus !== 'deny'
                    => 'success',
                $transactionStatus === 'pending'
                    => 'pending',
                default
                    => 'failed',
            };

            // order_id is "INV-XXXX-timestamp"; extract invoice_number prefix
            // We stored order_id as invoice_number + '-' + time()
            // so we extract the invoice by matching the invoice_number part
            $invoiceNumber = $this->extractInvoiceNumber($orderId);

            $invoice = Invoice::where('invoice_number', $invoiceNumber)->first();

            if (! $invoice) {
                Log::warning('[Midtrans] Invoice not found for order_id: ' . $orderId);
                return response()->json(['status' => 'ok']);
            }

            // Find the pending payment record for this invoice
            $payment = Payment::where('invoice_id', $invoice->id)
                ->where('payment_gateway', 'midtrans')
                ->orderByDesc('created_at')
                ->first();

            if ($payment) {
                $payment->update([
                    'transaction_id' => $notification->transaction_id ?? null,
                    'status'         => $status,
                    'paid_at'        => $status === 'success' ? now() : null,
                ]);
            } else {
                // Create payment record if missing (e.g. direct callback without prior createTransaction call)
                $payment = Payment::create([
                    'invoice_id'     => $invoice->id,
                    'payment_gateway'=> 'midtrans',
                    'transaction_id' => $notification->transaction_id ?? null,
                    'amount'         => $invoice->amount,
                    'status'         => $status,
                    'paid_at'        => $status === 'success' ? now() : null,
                ]);
            }

            // Trigger post-payment success side-effects (unsuspend + extend due_date)
            if ($status === 'success') {
                $this->billingService->handleSuccessfulPayment($payment);
            }

        } catch (\Throwable $e) {
            Log::error('[Midtrans] Callback error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
        }

        // Always return 200 to Midtrans
        return response()->json(['status' => 'ok']);
    }

    // ─────────────────────────────────────────────────────────────────────────

    private function configureMidtrans(): void
    {
        MidtransConfig::$serverKey    = config('midtrans.server_key');
        MidtransConfig::$isProduction = config('midtrans.is_production');
        MidtransConfig::$isSanitized  = true;
        MidtransConfig::$is3ds        = true;
    }

    /**
     * Extract the invoice number from the Midtrans order_id.
     * order_id format: {invoice_number}-{unix_timestamp}
     */
    private function extractInvoiceNumber(string $orderId): string
    {
        // Remove the trailing "-{timestamp}" suffix (last segment after last dash-digits)
        return preg_replace('/-\d+$/', '', $orderId);
    }
}
