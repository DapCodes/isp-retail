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

        {{-- Statistics Grid --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <div class="bg-white border-2 border-[var(--ink)] p-4 sm:p-5 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-[var(--signal)]"></div>
                <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500">Total Customer</div>
                <div class="mt-1 text-2xl font-bold text-gray-900">{{ $total_customers }}</div>
            </div>
            <div class="bg-white border-2 border-[var(--ink)] p-4 sm:p-5 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-[var(--good)]"></div>
                <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500">Customer Active</div>
                <div class="mt-1 text-2xl font-bold text-[var(--good)]">{{ $active_customers }}</div>
            </div>
            <div class="bg-white border-2 border-[var(--ink)] p-4 sm:p-5 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-[var(--warn)]"></div>
                <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500">Customer Suspended</div>
                <div class="mt-1 text-2xl font-bold text-[var(--warn)]">{{ $suspended_customers }}</div>
            </div>
            <div class="bg-white border-2 border-[var(--ink)] p-4 sm:p-5 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-red-500"></div>
                <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500">Invoice Unpaid</div>
                <div class="mt-1 text-2xl font-bold text-red-500">{{ $unpaid_invoices }}</div>
            </div>
            <div class="bg-white border-2 border-[var(--ink)] p-4 sm:p-5 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-green-600"></div>
                <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500">Invoice Paid</div>
                <div class="mt-1 text-2xl font-bold text-green-600">{{ $paid_invoices }}</div>
            </div>
            <div class="bg-white border-2 border-[var(--ink)] p-4 sm:p-5 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-purple-500"></div>
                <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500">Pendapatan Bulan Ini</div>
                <div class="mt-1 text-lg font-bold text-gray-900 truncate" title="Rp {{ number_format($revenue_this_month, 0, ',', '.') }}">
                    Rp {{ number_format($revenue_this_month, 0, ',', '.') }}
                </div>
            </div>
        </div>

        {{-- Monitoring Online PPPoE --}}
        <div class="bg-white border-2 border-[var(--ink)] overflow-hidden">
            <div class="px-4 py-3 border-b-2 border-[var(--ink)] flex items-center justify-between">
                <div class="flex items-center gap-2 font-mono-tech text-[11px] uppercase tracking-wide text-gray-700">
                    <span class="w-2 h-2 rounded-full bg-[var(--good)] pulse-dot"></span>
                    Monitoring Online PPPoE ({{ $online_sessions->count() }})
                </div>
                <span class="font-mono-tech text-[9px] uppercase bg-gray-100 text-gray-500 px-2 py-0.5 border border-gray-200">Live Status</span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-[var(--paper)] text-gray-500 font-mono-tech text-[10px] uppercase tracking-wide border-b border-[var(--ink)]">
                        <tr>
                            <th class="p-3 text-left">Username</th>
                            <th class="p-3 text-left">IP Address</th>
                            <th class="p-3 text-left">Login Sejak</th>
                            <th class="p-3 text-left">Upload</th>
                            <th class="p-3 text-left">Download</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-mono-tech text-xs">
                        @forelse ($online_sessions as $session)
                            <tr class="hover:bg-[var(--paper)]">
                                <td class="p-3 font-semibold text-gray-900 whitespace-nowrap">{{ $session->username }}</td>
                                <td class="p-3 text-gray-600">{{ $session->framedipaddress }}</td>
                                <td class="p-3 text-gray-500">{{ $session->acctstarttime->format('d M Y H:i:s') }}</td>
                                <td class="p-3 text-blue-600 whitespace-nowrap">
                                    &uarr; {{ number_format($session->acctinputoctets / 1048576, 2) }} MB
                                </td>
                                <td class="p-3 text-green-600 whitespace-nowrap">
                                    &darr; {{ number_format($session->acctoutputoctets / 1048576, 2) }} MB
                                </td>
                                <td class="p-3 text-right whitespace-nowrap font-sans text-sm">
                                    <form action="{{ route('network.disconnect', $session->radacctid) }}" method="POST" onsubmit="return confirm('Putus sesi pelanggan ini?')">
                                        @csrf
                                        <button type="submit" class="text-red-500 hover:text-red-700 font-medium">Disconnect</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-gray-400 font-sans">Tidak ada sesi PPPoE yang online saat ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Charts Grid --}}
        <div class="grid lg:grid-cols-2 gap-4">
            <div class="bg-white border-2 border-[var(--ink)] p-4 sm:p-5">
                <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500 mb-3">Rangkuman Invoice</div>
                <div class="relative h-64">
                    <canvas id="invoiceChart"></canvas>
                </div>
            </div>
            <div class="bg-white border-2 border-[var(--ink)] p-4 sm:p-5">
                <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500 mb-3">Distribusi Status Pelanggan</div>
                <div class="relative h-64">
                    <canvas id="customerChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
    <script>
        const ink = '#0E0E10';

        new Chart(document.getElementById('invoiceChart'), {
            type: 'bar',
            data: {
                labels: ['Invoice Lunas', 'Invoice Belum Lunas'],
                datasets: [{
                    data: [{{ $paid_invoices }}, {{ $unpaid_invoices }}],
                    backgroundColor: ['#16A34A', '#EF4444'],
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
                labels: ['Aktif', 'Suspended', 'Terminated'],
                datasets: [{
                    data: [
                        {{ $active_customers }},
                        {{ $suspended_customers }},
                        {{ max($total_customers - ($active_customers + $suspended_customers), 0) }}
                    ],
                    backgroundColor: ['#16A34A', '#F5A623', '#EF4444'],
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
