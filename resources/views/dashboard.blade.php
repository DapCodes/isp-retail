<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-primary-800 leading-tight">Dashboard</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-primary-50 text-primary-800 rounded">{{ session('success') }}</div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="bg-white p-6 rounded shadow">
                    <div class="text-sm text-primary-700">Total Pelanggan</div>
                    <div class="text-2xl font-bold">{{ $total_customers }}</div>
                </div>
                <div class="bg-white p-6 rounded shadow">
                    <div class="text-sm text-primary-700">Pelanggan Aktif</div>
                    <div class="text-2xl font-bold">{{ $active_customers }}</div>
                </div>
                <div class="bg-white p-6 rounded shadow">
                    <div class="text-sm text-primary-700">Invoice Belum Lunas</div>
                    <div class="text-2xl font-bold">{{ $unpaid_invoices }}</div>
                </div>
                <div class="bg-white p-6 rounded shadow">
                    <div class="text-sm text-primary-700">Pendapatan Bulan Ini</div>
                    <div class="text-2xl font-bold">Rp {{ number_format($revenue_this_month, 0, ',', '.') }}</div>
                </div>
                <div class="bg-white p-6 rounded shadow">
                    <div class="text-sm text-primary-700">Tiket Terbuka</div>
                    <div class="text-2xl font-bold">{{ $open_tickets }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
