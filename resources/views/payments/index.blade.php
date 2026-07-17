<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Pembayaran (Billing)</h2>
    </x-slot>

    <div class="space-y-4">

        @if (session('success'))
            <div class="border-2 border-[var(--good)] bg-green-50 text-green-700 text-sm px-4 py-3">{{ session('success') }}</div>
        @endif

        <div class="bg-white border-2 border-[var(--ink)] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="border-b-2 border-[var(--ink)] font-mono-tech text-[11px] uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="p-3 text-left">Invoice</th>
                            <th class="p-3 text-left">Metode</th>
                            <th class="p-3 text-left font-mono-tech">Transaction ID</th>
                            <th class="p-3 text-left">Tanggal</th>
                            <th class="p-3 text-left">Jumlah</th>
                            <th class="p-3 text-left">Status</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-mono-tech text-xs">
                        @forelse ($payments as $payment)
                            <tr class="hover:bg-[var(--paper)]">
                                <td class="p-3 font-sans text-sm font-semibold text-[var(--signal)] whitespace-nowrap">
                                    <a href="{{ route('invoices.show', $payment->invoice_id) }}" class="underline hover:text-blue-800">
                                        {{ $payment->invoice->invoice_number ?? '-' }}
                                    </a>
                                </td>
                                <td class="p-3 font-sans text-sm uppercase text-gray-600 whitespace-nowrap">
                                    {{ $payment->payment_gateway }}
                                </td>
                                <td class="p-3 text-gray-900 whitespace-nowrap font-mono-tech">
                                    {{ $payment->transaction_id ?? '-' }}
                                </td>
                                <td class="p-3 text-gray-500 whitespace-nowrap">
                                    {{ $payment->paid_at ? $payment->paid_at->format('d M Y H:i') : 'Belum Bayar' }}
                                </td>
                                <td class="p-3 text-gray-900 whitespace-nowrap font-sans text-sm">
                                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                </td>
                                <td class="p-3"><x-badge :status="$payment->status" /></td>
                                <td class="p-3 text-right whitespace-nowrap font-sans text-sm">
                                    <form action="{{ route('payments.update', $payment) }}" method="POST" class="flex justify-end gap-2 items-center">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" class="border-2 border-[var(--ink)] text-xs px-2 py-1 focus:outline-none focus:border-[var(--signal)]">
                                            @foreach (['pending', 'success', 'failed'] as $status)
                                                <option value="{{ $status }}" @selected($payment->status === $status)>{{ ucfirst($status) }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="px-2 py-1.5 border-2 border-[var(--ink)] bg-[var(--paper)] text-[10px] uppercase font-mono-tech hover:bg-gray-200 transition">
                                            Update
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-6 text-center text-gray-400 font-sans text-sm">Belum ada pembayaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $payments->links() }}
    </div>
</x-app-layout>