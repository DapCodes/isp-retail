<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Paket Internet</h2>
    </x-slot>

    <div class="space-y-4">

        @if (session('success'))
            <div class="border-2 border-[var(--good)] bg-green-50 text-green-700 text-sm px-4 py-3">{{ session('success') }}</div>
        @endif

        <div class="flex justify-end">
            <a href="{{ route('packages.create') }}" class="inline-flex items-center px-4 py-2 border-2 border-[var(--ink)] bg-[var(--ink)] text-white text-sm font-medium hard-shadow-sm hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-0 active:translate-y-0 active:shadow-none transition">
                Tambah Paket
            </a>
        </div>

        <div class="bg-white border-2 border-[var(--ink)] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="border-b-2 border-[var(--ink)] font-mono-tech text-[11px] uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="p-3 text-left">Nama Paket</th>
                            <th class="p-3 text-left">Download</th>
                            <th class="p-3 text-left">Upload</th>
                            <th class="p-3 text-left">Harga</th>
                            <th class="p-3 text-left hidden md:table-cell">Radius Profile</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($packages as $package)
                            <tr class="hover:bg-[var(--paper)]">
                                <td class="p-3 font-medium text-[var(--signal)]">
                                    <a href="{{ route('packages.show', $package) }}" class="underline hover:text-blue-800">
                                        {{ $package->package_name }}
                                    </a>
                                </td>
                                <td class="p-3 whitespace-nowrap">{{ $package->download_speed }} Mbps</td>
                                <td class="p-3 whitespace-nowrap">{{ $package->upload_speed }} Mbps</td>
                                <td class="p-3 whitespace-nowrap">Rp {{ number_format($package->price, 0, ',', '.') }}</td>
                                <td class="p-3 hidden md:table-cell text-gray-500">{{ $package->radius_profile }}</td>
                                <td class="p-3 text-right whitespace-nowrap">
                                    <a href="{{ route('packages.show', $package) }}" class="text-[var(--signal)] hover:text-blue-800 font-medium mr-3">Detail</a>
                                    <a href="{{ route('packages.edit', $package) }}" class="text-gray-600 hover:text-gray-900 font-medium">Edit</a>
                                    <form action="{{ route('packages.destroy', $package) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus paket ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ml-3 text-red-500 hover:text-red-700 font-medium">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-gray-400">Belum ada paket.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $packages->links() }}
    </div>
</x-app-layout>