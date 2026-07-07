<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tagihan Saya</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">No. Invoice</th>
                            <th class="p-3">Periode</th>
                            <th class="p-3">Jumlah</th>
                            <th class="p-3">Jatuh Tempo</th>
                            <th class="p-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($invoices as $invoice)
                            <tr class="border-t">
                                <td class="p-3">{{ $invoice->invoice_number }}</td>
                                <td class="p-3">{{ $invoice->billing_period }}</td>
                                <td class="p-3">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                                <td class="p-3">{{ $invoice->due_date }}</td>
                                <td class="p-3">{{ $invoice->status }}</td>
                            </tr>
                        @empty
                            <tr><td class="p-3" colspan="5">Belum ada tagihan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($invoices, 'links'))
                <div class="mt-4">{{ $invoices->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
