<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <h2 class="font-semibold text-gray-900">Detail Paket - {{ $package->package_name }}</h2>
            <a href="{{ route('packages.index') }}" class="inline-flex items-center px-3 py-1.5 border-2 border-[var(--ink)] bg-white text-xs font-medium hard-shadow-sm hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-0 active:translate-y-0 transition">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="max-w-md bg-white border-2 border-[var(--ink)] p-6 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-1 bg-[var(--signal)]"></div>
        
        <div class="space-y-6">
            <div>
                <div class="text-[10px] uppercase font-mono-tech text-gray-400">Paket</div>
                <div class="text-2xl font-bold text-gray-900">{{ $package->package_name }}</div>
                <div class="text-xs text-gray-500 font-mono-tech mt-1">
                    Download: {{ $package->download_speed }} Mbps &nbsp;|&nbsp; Upload: {{ $package->upload_speed }} Mbps
                </div>
            </div>

            <div>
                <div class="text-[10px] uppercase font-mono-tech text-gray-400">Harga</div>
                <div class="text-xl font-bold text-[var(--good)]">Rp {{ number_format($package->price, 0, ',', '.') }}</div>
            </div>

            <div>
                <div class="text-[10px] uppercase font-mono-tech text-gray-400">Radius Profile</div>
                <div class="mt-1">
                    <span class="px-2 py-1 border-2 border-[var(--ink)] bg-gray-50 font-mono-tech text-xs">
                        {{ $package->radius_profile ?: 'Tidak ada profile' }}
                    </span>
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                <div>
                    <div class="text-[10px] uppercase font-mono-tech text-gray-400">Jumlah Pengguna</div>
                    <div class="text-sm font-bold text-gray-800">{{ $package->services_count ?? 0 }} Layanan Aktif</div>
                </div>
                <a href="{{ route('packages.edit', $package) }}" class="px-3 py-1.5 border-2 border-[var(--ink)] bg-[var(--paper)] text-xs font-semibold hard-shadow-sm hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-0 active:translate-y-0 transition">
                    Edit Paket
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
