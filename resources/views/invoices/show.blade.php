<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Invoice {{ $invoice->invoice_number }}</h2>
    </x-slot>

    <div class="max-w-3xl space-y-4">

        <div class="bg-white border-2 border-[var(--ink)] p-5 sm:p-6 grid sm:grid-cols-2 gap-5 text-sm">
            <div>
                <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500">Pelanggan</div>
                <div class="text-gray-900 mt-0.5">{{ $invoice->customer->name ?? '-' }}</div>
            </div>
            <div>
                <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500">Periode</div>
                <div class="text-gray-900 mt-0.5">{{ $invoice->billing_period }}</div>
            </div>
            <div>
                <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500">Jatuh Tempo</div>
                <div class="text-gray-900 mt-0.5">{{ $invoice->due_date }}</div>
            </div>
            <div>
                <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500 mb-1">Status</div>
                <x-badge :status="$invoice->status" />
            </div>
            <div class="sm:col-span-2 pt-1 border-t-2 border-[var(--ink)]/10">
                <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500">Total</div>
                <div class="text-xl font-semibold text-gray-900 mt-0.5">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="bg-white border-2 border-[var(--ink)] overflow-hidden">
            <div class="px-4 py-3 border-b-2 border-[var(--ink)] font-mono-tech text-[11px] uppercase tracking-wide text-gray-500">Rincian Item</div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-[var(--paper)] text-gray-500 font-mono-tech text-[10px] uppercase tracking-wide">
                        <tr>
                            <th class="p-3 text-left">Deskripsi</th>
                            <th class="p-3 text-left">Qty</th>
                            <th class="p-3 text-left">Harga</th>
                            <th class="p-3 text-left">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($invoice->items as $item)
                            <tr>
                                <td class="p-3">{{ $item->description }}</td>
                                <td class="p-3">{{ $item->qty }}</td>
                                <td class="p-3 whitespace-nowrap">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="p-3 whitespace-nowrap">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white border-2 border-[var(--ink)] p-5 sm:p-6">
            <div class="font-mono-tech text-[11px] uppercase tracking-wide text-gray-500 mb-3">Riwayat Pembayaran</div>
            @forelse ($invoice->payments as $payment)
                <div class="flex flex-wrap items-center justify-between gap-2 text-sm py-2.5 border-t border-gray-100 first:border-t-0 first:pt-0">
                    <span class="text-gray-600">{{ $payment->payment_gateway }}</span>
                    <span class="font-medium text-gray-900">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                    <x-badge :status="$payment->status" />
                </div>
            @empty
                <p class="text-sm text-gray-400">Belum ada pembayaran.</p>
            @endforelse
        </div>

        <a href="{{ route('invoices.index') }}" class="inline-flex items-center gap-1 font-mono-tech text-xs uppercase tracking-wide text-gray-500 hover:text-gray-900">&larr; Kembali ke daftar invoice</a>
    </div>
</x-app-layout>