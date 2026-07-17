<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Invoice Reminder</h2>
    </x-slot>

    <div class="space-y-4">
        <div class="bg-white border-2 border-[var(--ink)] p-4 text-xs font-mono-tech text-gray-500 uppercase tracking-wide">
            Daftar Invoice Belum Lunas (Unpaid) dengan jatuh tempo dalam &le; 3 hari.
        </div>

        <div class="bg-white border-2 border-[var(--ink)] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="border-b-2 border-[var(--ink)] font-mono-tech text-[11px] uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="p-3 text-left">No. Invoice</th>
                            <th class="p-3 text-left">Pelanggan</th>
                            <th class="p-3 text-left hidden sm:table-cell">Periode</th>
                            <th class="p-3 text-left">Jumlah</th>
                            <th class="p-3 text-left">Jatuh Tempo</th>
                            <th class="p-3 text-left">Status</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($invoices as $invoice)
                            <tr class="hover:bg-[var(--paper)]">
                                <td class="p-3 font-medium text-gray-900 whitespace-nowrap">{{ $invoice->invoice_number }}</td>
                                <td class="p-3">{{ $invoice->customer->name ?? '-' }}</td>
                                <td class="p-3 hidden sm:table-cell text-gray-500">{{ $invoice->billing_period }}</td>
                                <td class="p-3 whitespace-nowrap">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                                <td class="p-3 text-red-500 font-bold whitespace-nowrap">{{ $invoice->due_date ? $invoice->due_date->format('d M Y') : '-' }}</td>
                                <td class="p-3"><x-badge :status="$invoice->status" /></td>
                                <td class="p-3 text-right whitespace-nowrap font-sans text-sm">
                                    <a href="{{ route('invoices.show', $invoice) }}" class="text-[var(--signal)] hover:text-blue-800 font-medium">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-6 text-center text-gray-400">Tidak ada tagihan yang mendekati tanggal jatuh tempo dalam 3 hari ke depan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $invoices->links() }}
    </div>
</x-app-layout>
