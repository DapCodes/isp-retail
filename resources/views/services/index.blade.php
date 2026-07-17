<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Layanan Internet</h2>
    </x-slot>

    <div class="space-y-4">
        @if (session('success'))
            <div class="border-2 border-[var(--good)] bg-green-50 text-green-700 text-sm px-4 py-3">{{ session('success') }}</div>
        @endif

        <div class="flex justify-end">
            <a href="{{ route('services.create') }}" class="inline-flex items-center px-4 py-2 border-2 border-[var(--ink)] bg-[var(--ink)] text-white text-sm font-medium hard-shadow-sm hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-0 active:translate-y-0 active:shadow-none transition">
                Tambah Layanan
            </a>
        </div>

        <div class="bg-white border-2 border-[var(--ink)] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="border-b-2 border-[var(--ink)] font-mono-tech text-[11px] uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="p-3 text-left">Username PPPoE</th>
                            <th class="p-3 text-left">Customer</th>
                            <th class="p-3 text-left">Paket Internet</th>
                            <th class="p-3 text-left">Status</th>
                            <th class="p-3 text-left hidden sm:table-cell">Tanggal Mulai</th>
                            <th class="p-3 text-left hidden md:table-cell">Jatuh Tempo</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($services as $service)
                            <tr class="hover:bg-[var(--paper)] font-mono-tech text-xs">
                                <td class="p-3 font-bold text-[var(--signal)] whitespace-nowrap">
                                    <a href="{{ route('customers.show', $service->customer_id) }}" class="underline hover:text-blue-800 font-mono-tech">
                                        {{ $service->username }}
                                    </a>
                                </td>
                                <td class="p-3 font-sans text-sm text-gray-900 whitespace-nowrap">
                                    <a href="{{ route('customers.show', $service->customer_id) }}" class="hover:text-[var(--signal)] font-medium">
                                        {{ $service->customer->name ?? '-' }}
                                    </a>
                                </td>
                                <td class="p-3 font-sans text-sm text-gray-700 whitespace-nowrap">
                                    {{ $service->package->package_name ?? '-' }}
                                    <span class="text-xs text-[var(--signal)] font-mono-tech">({{ $service->package->download_speed ?? 0 }}M/{{ $service->package->upload_speed ?? 0 }}M)</span>
                                </td>
                                <td class="p-3 font-sans text-sm"><x-badge :status="$service->service_status" /></td>
                                <td class="p-3 hidden sm:table-cell text-gray-500 whitespace-nowrap">
                                    {{ $service->start_date ? $service->start_date->format('d M Y') : '-' }}
                                </td>
                                <td class="p-3 hidden md:table-cell text-red-500 font-bold whitespace-nowrap">
                                    {{ $service->due_date ? $service->due_date->format('d M Y') : '-' }}
                                </td>
                                <td class="p-3 text-right whitespace-nowrap font-sans text-sm">
                                    <a href="{{ route('services.edit', $service) }}" class="text-gray-600 hover:text-gray-900 font-medium">Edit</a>
                                    <form action="{{ route('services.destroy', $service) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus layanan ini? Seluruh data FreeRADIUS untuk username ini akan ikut terhapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ml-3 text-red-500 hover:text-red-700 font-medium">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-6 text-center text-gray-400 font-sans">Belum ada layanan internet terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $services->links() }}
    </div>
</x-app-layout>
