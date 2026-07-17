<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Data Customer</h2>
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
                            <th class="p-3 text-left">Kode Pelanggan</th>
                            <th class="p-3 text-left">Nama</th>
                            <th class="p-3 text-left">Telepon</th>
                            <th class="p-3 text-left hidden md:table-cell">Alamat</th>
                            <th class="p-3 text-left">Status</th>
                            <th class="p-3 text-left hidden sm:table-cell">Tanggal Aktivasi</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($customers as $customer)
                            <tr class="hover:bg-[var(--paper)]">
                                <td class="p-3 font-medium text-[var(--signal)] whitespace-nowrap">
                                    <a href="{{ route('customers.show', $customer) }}" class="underline hover:text-blue-800">
                                        {{ $customer->customer_code }}
                                    </a>
                                </td>
                                <td class="p-3 font-medium text-gray-900 whitespace-nowrap">
                                    <a href="{{ route('customers.show', $customer) }}" class="hover:text-[var(--signal)]">
                                        {{ $customer->name }}
                                    </a>
                                </td>
                                <td class="p-3 text-gray-500 whitespace-nowrap">{{ $customer->phone ?? '-' }}</td>
                                <td class="p-3 hidden md:table-cell text-gray-500 truncate max-w-xs" title="{{ $customer->address }}">{{ $customer->address ?? '-' }}</td>
                                <td class="p-3"><x-badge :status="$customer->status" /></td>
                                <td class="p-3 hidden sm:table-cell text-gray-500 whitespace-nowrap">
                                    {{ $customer->activation_date ? $customer->activation_date->format('d M Y') : 'Belum Aktif' }}
                                </td>
                                <td class="p-3 text-right whitespace-nowrap">
                                    <a href="{{ route('customers.show', $customer) }}" class="text-[var(--signal)] hover:text-blue-800 font-medium mr-3">Detail</a>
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
                                <td colspan="7" class="p-6 text-center text-gray-400">Belum ada pelanggan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $customers->links() }}
    </div>
</x-app-layout>
