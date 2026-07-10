<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Pembayaran</h2>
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
                            <th class="p-3 text-left hidden sm:table-cell">Pelanggan</th>
                            <th class="p-3 text-left">Gateway</th>
                            <th class="p-3 text-left">Jumlah</th>
                            <th class="p-3 text-left">Status</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($payments as $payment)
                            <tr class="hover:bg-[var(--paper)]">
                                <td class="p-3 font-medium text-gray-900 whitespace-nowrap">{{ $payment->invoice->invoice_number ?? '-' }}</td>
                                <td class="p-3 hidden sm:table-cell">{{ $payment->invoice->customer->name ?? '-' }}</td>
                                <td class="p-3">{{ $payment->payment_gateway }}</td>
                                <td class="p-3 whitespace-nowrap">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                <td class="p-3"><x-badge :status="$payment->status" /></td>
                                <td class="p-3 text-right">
                                    <form action="{{ route('payments.update', $payment) }}" method="POST" class="flex justify-end gap-2">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" class="border-2 border-[var(--ink)] text-xs px-2 py-1 focus:outline-none focus:border-[var(--signal)]">
                                            @foreach (['pending', 'success', 'failed'] as $status)
                                                <option value="{{ $status }}" @selected($payment->status === $status)>{{ ucfirst($status) }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="font-mono-tech text-[11px] uppercase tracking-wide text-gray-600 hover:text-gray-900">Update</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-gray-400">Belum ada pembayaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $payments->links() }}
    </div>
</x-app-layout>