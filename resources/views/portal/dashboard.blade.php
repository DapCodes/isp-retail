<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Portal Pelanggan</h2>
    </x-slot>

    <div class="max-w-2xl">

        @if (session('success'))
            <div class="mb-4 border-2 border-[var(--good)] bg-green-50 text-green-700 text-sm px-4 py-3">{{ session('success') }}</div>
        @endif

        @if ($customer)
            <div class="bg-white border-2 border-[var(--ink)] p-5 sm:p-6 space-y-3 text-sm">
                <div class="flex justify-between items-center">
                    <span class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500">Nama</span>
                    <span class="text-gray-900 font-medium">{{ $customer->name }}</span>
                </div>
                <div class="flex justify-between items-center pt-3 border-t border-gray-100">
                    <span class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500">Kode Pelanggan</span>
                    <span class="text-gray-900">{{ $customer->customer_code }}</span>
                </div>
                <div class="flex justify-between items-center pt-3 border-t border-gray-100">
                    <span class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500">Status Layanan</span>
                    <x-badge :status="$customer->status" />
                </div>
                <div class="flex justify-between items-start gap-4 pt-3 border-t border-gray-100">
                    <span class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500 shrink-0">Alamat</span>
                    <span class="text-gray-900 text-right">{{ $customer->address }}</span>
                </div>
            </div>
        @else
            <div class="border-2 border-[var(--warn)] bg-amber-50 text-amber-700 text-sm px-4 py-3">
                Akun kamu belum terhubung ke data pelanggan. Hubungi admin.
            </div>
        @endif
    </div>
</x-app-layout>