<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Invoice</h2>
    </x-slot>

    <div class="space-y-4">

        @if (session('success'))
            <div class="border-2 border-[var(--good)] bg-green-50 text-green-700 text-sm px-4 py-3">{{ session('success') }}</div>
        @endif

        <div class="flex justify-end">
            <a href="{{ route('invoices.create') }}" class="inline-flex items-center px-4 py-2 border-2 border-[var(--ink)] bg-[var(--ink)] text-white text-sm font-medium hard-shadow-sm hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-0 active:translate-y-0 active:shadow-none transition">
                Buat Invoice
            </a>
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
                            <th class="p-3 text-left hidden md:table-cell">Jatuh Tempo</th>
                            <th class="p-3 text-left">Status</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($invoices as $invoice)
                            <tr class="hover:bg-[var(--paper)]">
                                <td class="p-3 font-medium text-[var(--signal)] whitespace-nowrap">
                                    <a href="{{ route('invoices.show', $invoice) }}" class="underline hover:text-blue-800">{{ $invoice->invoice_number }}</a>
                                </td>
                                <td class="p-3">{{ $invoice->customer->name ?? '-' }}</td>
                                <td class="p-3 hidden sm:table-cell text-gray-500">{{ $invoice->billing_period }}</td>
                                <td class="p-3 whitespace-nowrap">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                                <td class="p-3 hidden md:table-cell text-gray-500">{{ $invoice->due_date ? $invoice->due_date->format('d M Y') : '-' }}</td>
                                <td class="p-3"><x-badge :status="$invoice->status" /></td>
                                <td class="p-3 text-right whitespace-nowrap">
                                    <a href="{{ route('invoices.show', $invoice) }}" class="text-[var(--signal)] hover:text-blue-800 font-medium">Detail</a>
                                    @if (in_array($invoice->status, ['unpaid', 'overdue']))
                                        <a href="{{ route('invoices.show', $invoice) }}" class="ml-3 text-[var(--good)] hover:text-green-700 font-semibold">Bayar</a>
                                    @endif
                                    <a href="{{ route('invoices.edit', $invoice) }}" class="ml-3 text-gray-600 hover:text-gray-900 font-medium">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-6 text-center text-gray-400">Belum ada invoice.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $invoices->links() }}
    </div>
</x-app-layout>