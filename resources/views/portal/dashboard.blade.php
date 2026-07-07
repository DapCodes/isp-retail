<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Portal Pelanggan</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-primary-50 text-primary-800 rounded">{{ session('success') }}</div>
            @endif

            @if ($customer)
                <div class="bg-white p-6 rounded shadow space-y-2">
                    <p><strong>Nama:</strong> {{ $customer->name }}</p>
                    <p><strong>Kode Pelanggan:</strong> {{ $customer->customer_code }}</p>
                    <p><strong>Status Layanan:</strong> {{ $customer->status }}</p>
                    <p><strong>Alamat:</strong> {{ $customer->address }}</p>
                </div>
            @else
                <div class="bg-yellow-100 text-yellow-800 p-4 rounded">
                    Akun kamu belum terhubung ke data pelanggan. Hubungi admin.
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
