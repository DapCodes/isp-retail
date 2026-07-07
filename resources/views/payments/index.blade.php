<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pembayaran</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-primary-50 text-primary-800 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white shadow rounded overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Invoice</th>
                            <th class="p-3">Pelanggan</th>
                            <th class="p-3">Gateway</th>
                            <th class="p-3">Jumlah</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payments as $payment)
                            <tr class="border-t">
                                <td class="p-3">{{ $payment->invoice->invoice_number ?? '-' }}</td>
                                <td class="p-3">{{ $payment->invoice->customer->name ?? '-' }}</td>
                                <td class="p-3">{{ $payment->payment_gateway }}</td>
                                <td class="p-3">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                <td class="p-3">{{ $payment->status }}</td>
                                <td class="p-3">
                                    <form action="{{ route('payments.update', $payment) }}" method="POST" class="flex gap-2">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" class="border-gray-300 rounded text-sm">
                                            @foreach (['pending', 'success', 'failed'] as $status)
                                                <option value="{{ $status }}" @selected($payment->status === $status)>{{ $status }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="text-blue-600">Update</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $payments->links() }}</div>
        </div>
    </div>
</x-app-layout>
