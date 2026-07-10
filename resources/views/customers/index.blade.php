<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Pelanggan</h2>
    </x-slot>

    <div class="space-y-4">

        @if (session('success'))
            <div class="border-2 border-[var(--good)] bg-green-50 text-green-700 text-sm px-4 py-3">{{ session('success') }}</div>
        @endif

        <div class="flex justify-end">
            <a href="{{ route('customers.create') }}" class="inline-flex items-center px-4 py-2 border-2 border-[var(--ink)] bg-[var(--ink)] text-white text-sm font-medium hard-shadow-sm hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-0 active:translate-y-0 active:shadow-none transition">
                Tambah Pelanggan
            </a>
        </div>

        <div class="bg-white border-2 border-[var(--ink)] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="border-b-2 border-[var(--ink)] font-mono-tech text-[11px] uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="p-3 text-left">Kode</th>
                            <th class="p-3 text-left">Nama</th>
                            <th class="p-3 text-left hidden sm:table-cell">Email</th>
                            <th class="p-3 text-left hidden md:table-cell">Telepon</th>
                            <th class="p-3 text-left">Status</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($customers as $customer)
                            <tr class="hover:bg-[var(--paper)]">
                                <td class="p-3 font-medium text-gray-900 whitespace-nowrap">{{ $customer->customer_code }}</td>
                                <td class="p-3">{{ $customer->name }}</td>
                                <td class="p-3 hidden sm:table-cell text-gray-500">{{ $customer->email }}</td>
                                <td class="p-3 hidden md:table-cell text-gray-500">{{ $customer->phone }}</td>
                                <td class="p-3"><x-badge :status="$customer->status" /></td>
                                <td class="p-3 text-right whitespace-nowrap">
                                    <a href="{{ route('customers.edit', $customer) }}" class="text-gray-600 hover:text-gray-900 font-medium">Edit</a>
                                    <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus pelanggan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ml-3 text-red-500 hover:text-red-700 font-medium">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-gray-400">Belum ada pelanggan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $customers->links() }}
    </div>
</x-app-layout>
