<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Invoice {{ $invoice->invoice_number }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white p-6 rounded shadow">
                <p><strong>Pelanggan:</strong> {{ $invoice->customer->name ?? '-' }}</p>
                <p><strong>Periode:</strong> {{ $invoice->billing_period }}</p>
                <p><strong>Jatuh Tempo:</strong> {{ $invoice->due_date }}</p>
                <p><strong>Status:</strong> {{ $invoice->status }}</p>
                <p><strong>Total:</strong> Rp {{ number_format($invoice->amount, 0, ',', '.') }}</p>
            </div>

            <div class="bg-white p-6 rounded shadow">
                <h3 class="font-semibold mb-2">Rincian Item</h3>
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-2">Deskripsi</th>
                            <th class="p-2">Qty</th>
                            <th class="p-2">Harga</th>
                            <th class="p-2">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invoice->items as $item)
                            <tr class="border-t">
                                <td class="p-2">{{ $item->description }}</td>
                                <td class="p-2">{{ $item->qty }}</td>
                                <td class="p-2">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="p-2">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="bg-white p-6 rounded shadow">
                <h3 class="font-semibold mb-2">Riwayat Pembayaran</h3>
                @forelse ($invoice->payments as $payment)
                    <p>{{ $payment->payment_gateway }} - {{ $payment->status }} - Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
                @empty
                    <p class="text-gray-500">Belum ada pembayaran.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
