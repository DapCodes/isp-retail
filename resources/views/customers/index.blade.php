<x-app-layout>
        <x-slot name="header">
        <h2 class="font-semibold text-xl text-primary-800 leading-tight">Pelanggan</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-primary-50 text-primary-800 rounded">{{ session('success') }}</div>
            @endif

            <a href="{{ route('customers.create') }}" class="inline-block mb-4 px-4 py-2 bg-primary-700 text-white rounded">+ Tambah Pelanggan</a>

            <div class="bg-white shadow rounded overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-primary-50 text-left">
                        <tr>
                            <th class="p-3">Kode</th>
                            <th class="p-3">Nama</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Telepon</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($customers as $customer)
                            <tr class="border-t">
                                <td class="p-3">{{ $customer->customer_code }}</td>
                                <td class="p-3">{{ $customer->name }}</td>
                                <td class="p-3">{{ $customer->email }}</td>
                                <td class="p-3">{{ $customer->phone }}</td>
                                <td class="p-3">{{ $customer->status }}</td>
                                <td class="p-3 space-x-2">
                                    <a href="{{ route('customers.edit', $customer) }}" class="text-primary-700">Edit</a>
                                    <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus pelanggan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-primary-700">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $customers->links() }}</div>
        </div>
    </div>
</x-app-layout>
