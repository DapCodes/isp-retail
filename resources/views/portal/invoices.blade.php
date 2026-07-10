<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Tagihan Saya</h2>
    </x-slot>

    <div class="space-y-4">
        <div class="bg-white border-2 border-[var(--ink)] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="border-b-2 border-[var(--ink)] font-mono-tech text-[11px] uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="p-3 text-left">No. Invoice</th>
                            <th class="p-3 text-left hidden sm:table-cell">Periode</th>
                            <th class="p-3 text-left">Jumlah</th>
                            <th class="p-3 text-left hidden md:table-cell">Jatuh Tempo</th>
                            <th class="p-3 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($invoices as $invoice)
                            <tr class="hover:bg-[var(--paper)]">
                                <td class="p-3 font-medium text-gray-900 whitespace-nowrap">{{ $invoice->invoice_number }}</td>
                                <td class="p-3 hidden sm:table-cell text-gray-500">{{ $invoice->billing_period }}</td>
                                <td class="p-3 whitespace-nowrap">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                                <td class="p-3 hidden md:table-cell text-gray-500">{{ $invoice->due_date }}</td>
                                <td class="p-3"><x-badge :status="$invoice->status" /></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-gray-400">Belum ada tagihan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if (method_exists($invoices, 'links'))
            {{ $invoices->links() }}
        @endif
    </div>
</x-app-layout>