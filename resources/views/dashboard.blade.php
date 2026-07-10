<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Dashboard</h2>
    </x-slot>

    <div class="space-y-6">

        @if (session('success'))
            <div class="border-2 border-[var(--good)] bg-green-50 text-green-700 text-sm px-4 py-3">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-white border-2 border-[var(--ink)] p-4 sm:p-5">
                <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500">Total Pelanggan</div>
                <div class="mt-1 text-2xl font-semibold text-gray-900">{{ $total_customers }}</div>
            </div>
            <div class="bg-white border-2 border-[var(--ink)] p-4 sm:p-5">
                <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500">Pelanggan Aktif</div>
                <div class="mt-1 text-2xl font-semibold text-gray-900">{{ $active_customers }}</div>
            </div>
            <div class="bg-white border-2 border-[var(--ink)] p-4 sm:p-5">
                <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500">Invoice Belum Lunas</div>
                <div class="mt-1 text-2xl font-semibold text-gray-900">{{ $unpaid_invoices }}</div>
            </div>
            <div class="bg-white border-2 border-[var(--ink)] p-4 sm:p-5">
                <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500">Pendapatan Bulan Ini</div>
                <div class="mt-1 text-2xl font-semibold text-gray-900">Rp {{ number_format($revenue_this_month, 0, ',', '.') }}</div>
            </div>
            <div class="bg-white border-2 border-[var(--ink)] p-4 sm:p-5">
                <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500">Tiket Terbuka</div>
                <div class="mt-1 text-2xl font-semibold text-gray-900">{{ $open_tickets }}</div>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 gap-4">
            <div class="bg-white border-2 border-[var(--ink)] p-4 sm:p-5">
                <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500 mb-3">Ringkasan Operasional</div>
                <div class="relative h-64">
                    <canvas id="summaryChart"></canvas>
                </div>
            </div>
            <div class="bg-white border-2 border-[var(--ink)] p-4 sm:p-5">
                <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500 mb-3">Status Pelanggan</div>
                <div class="relative h-64">
                    <canvas id="customerChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
    <script>
        const ink = '#0E0E10';

        new Chart(document.getElementById('summaryChart'), {
            type: 'bar',
            data: {
                labels: ['Pelanggan', 'Aktif', 'Invoice Belum Lunas', 'Tiket Terbuka'],
                datasets: [{
                    data: [{{ $total_customers }}, {{ $active_customers }}, {{ $unpaid_invoices }}, {{ $open_tickets }}],
                    backgroundColor: ['#2F6FED', '#16A34A', '#F5A623', '#0E0E10'],
                    borderColor: ink,
                    borderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#EEEEE9' } },
                    x: { grid: { display: false } }
                }
            }
        });

        new Chart(document.getElementById('customerChart'), {
            type: 'doughnut',
            data: {
                labels: ['Aktif', 'Tidak Aktif'],
                datasets: [{
                    data: [{{ $active_customers }}, {{ max($total_customers - $active_customers, 0) }}],
                    backgroundColor: ['#16A34A', '#D8D8D2'],
                    borderColor: ink,
                    borderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { family: 'Space Mono', size: 11 } } } }
            }
        });
    </script>
</x-app-layout>
