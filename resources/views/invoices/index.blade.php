<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Invoice</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-primary-50 text-primary-800 rounded">{{ session('success') }}</div>
            @endif

            <a href="{{ route('invoices.create') }}" class="inline-block mb-4 px-4 py-2 bg-gray-800 text-white rounded">+ Buat Invoice</a>

            <div class="bg-white shadow rounded overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">No. Invoice</th>
                            <th class="p-3">Pelanggan</th>
                            <th class="p-3">Periode</th>
                            <th class="p-3">Jumlah</th>
                            <th class="p-3">Jatuh Tempo</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invoices as $invoice)
                            <tr class="border-t">
                                <td class="p-3">{{ $invoice->invoice_number }}</td>
                                <td class="p-3">{{ $invoice->customer->name ?? '-' }}</td>
                                <td class="p-3">{{ $invoice->billing_period }}</td>
                                <td class="p-3">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                                <td class="p-3">{{ $invoice->due_date }}</td>
                                <td class="p-3">{{ $invoice->status }}</td>
                                <td class="p-3 space-x-2">
                                    <a href="{{ route('invoices.show', $invoice) }}" class="text-gray-700">Detail</a>
                                    <a href="{{ route('invoices.edit', $invoice) }}" class="text-blue-600">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $invoices->links() }}</div>
        </div>
    </div>
</x-app-layout>
