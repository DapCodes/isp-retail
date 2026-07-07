<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Paket Internet</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-primary-50 text-primary-800 rounded">{{ session('success') }}</div>
            @endif

            <a href="{{ route('packages.create') }}" class="inline-block mb-4 px-4 py-2 bg-gray-800 text-white rounded">+ Tambah Paket</a>

            <div class="bg-white shadow rounded overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Nama Paket</th>
                            <th class="p-3">Download</th>
                            <th class="p-3">Upload</th>
                            <th class="p-3">Harga</th>
                            <th class="p-3">Radius Profile</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($packages as $package)
                            <tr class="border-t">
                                <td class="p-3">{{ $package->package_name }}</td>
                                <td class="p-3">{{ $package->download_speed }} Mbps</td>
                                <td class="p-3">{{ $package->upload_speed }} Mbps</td>
                                <td class="p-3">Rp {{ number_format($package->price, 0, ',', '.') }}</td>
                                <td class="p-3">{{ $package->radius_profile }}</td>
                                <td class="p-3 space-x-2">
                                    <a href="{{ route('packages.edit', $package) }}" class="text-blue-600">Edit</a>
                                    <form action="{{ route('packages.destroy', $package) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus paket ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $packages->links() }}</div>
        </div>
    </div>
</x-app-layout>
