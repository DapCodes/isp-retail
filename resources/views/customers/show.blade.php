<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <h2 class="font-semibold text-gray-900">Detail Customer - {{ $customer->name }}</h2>
            <a href="{{ route('customers.index') }}" class="inline-flex items-center px-3 py-1.5 border-2 border-[var(--ink)] bg-white text-xs font-medium hard-shadow-sm hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-0 active:translate-y-0 transition">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="grid lg:grid-cols-3 gap-6">

        {{-- Left Column: Customer Profile & Service Info --}}
        <div class="lg:col-span-1 space-y-6">
            
            {{-- Profile Card --}}
            <div class="bg-white border-2 border-[var(--ink)] p-5 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-[var(--signal)]"></div>
                <div class="flex items-center justify-between mb-4">
                    <span class="font-mono-tech text-[10px] uppercase bg-gray-100 text-gray-500 px-2 py-0.5 border border-gray-200">Profil Pelanggan</span>
                    <x-badge :status="$customer->status" />
                </div>

                <div class="space-y-4">
                    <div>
                        <div class="text-[10px] uppercase font-mono-tech text-gray-400">Kode Pelanggan</div>
                        <div class="text-sm font-bold text-gray-900">{{ $customer->customer_code }}</div>
                    </div>
                    <div>
                        <div class="text-[10px] uppercase font-mono-tech text-gray-400">Nama Lengkap</div>
                        <div class="text-sm font-bold text-gray-900">{{ $customer->name }}</div>
                    </div>
                    <div>
                        <div class="text-[10px] uppercase font-mono-tech text-gray-400">Nomor Telepon</div>
                        <div class="text-sm font-medium text-gray-900">{{ $customer->phone ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="text-[10px] uppercase font-mono-tech text-gray-400">Alamat Email</div>
                        <div class="text-sm font-medium text-gray-500">{{ $customer->email ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="text-[10px] uppercase font-mono-tech text-gray-400">Alamat Rumah</div>
                        <div class="text-sm text-gray-700 leading-relaxed font-sans">{{ $customer->address ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="text-[10px] uppercase font-mono-tech text-gray-400">Tanggal Aktivasi</div>
                        <div class="text-sm font-semibold text-gray-900">{{ $customer->activation_date ? $customer->activation_date->format('d F Y') : 'Belum diaktivasi' }}</div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-100 flex items-center gap-3">
                    <a href="{{ route('customers.edit', $customer) }}" class="inline-flex items-center justify-center flex-1 px-3 py-1.5 border-2 border-[var(--ink)] bg-[var(--paper)] text-xs font-semibold text-gray-700 hard-shadow-sm hover:translate-x-[-1px] hover:translate-y-[-1px] transition">
                        Edit Profil
                    </a>
                </div>
            </div>

            {{-- PPPoE / Service Info --}}
            <div class="bg-white border-2 border-[var(--ink)] p-5 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-[var(--good)]"></div>
                <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500 mb-4 block">Layanan Internet & PPPoE</div>

                @forelse ($customer->services as $service)
                    <div class="space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                            <div>
                                <div class="text-[10px] uppercase font-mono-tech text-gray-400">Paket Internet</div>
                                <div class="text-sm font-bold text-gray-900">{{ $service->package->package_name ?? '-' }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-[10px] uppercase font-mono-tech text-gray-400">Kecepatan</div>
                                <div class="text-xs font-bold text-[var(--signal)] font-mono-tech">
                                    {{ $service->package->download_speed ?? 0 }}M/{{ $service->package->upload_speed ?? 0 }}M
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="text-[10px] uppercase font-mono-tech text-gray-400">PPPoE Username</div>
                            <div class="text-sm font-bold font-mono-tech text-gray-900">{{ $service->username }}</div>
                        </div>

                        <div>
                            <div class="text-[10px] uppercase font-mono-tech text-gray-400">PPPoE Password</div>
                            <div class="text-sm font-mono-tech text-gray-600">{{ $service->password }}</div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 pt-2">
                            <div>
                                <div class="text-[10px] uppercase font-mono-tech text-gray-400">Mulai Berlangganan</div>
                                <div class="text-xs font-medium text-gray-700">
                                    {{ $service->start_date ? $service->start_date->format('d M Y') : '-' }}
                                </div>
                            </div>
                            <div>
                                <div class="text-[10px] uppercase font-mono-tech text-gray-400">Jatuh Tempo</div>
                                <div class="text-xs font-bold text-red-500">
                                    {{ $service->due_date ? $service->due_date->format('d F Y') : '-' }}
                                </div>
                            </div>
                        </div>

                        <div class="pt-2">
                            <div class="text-[10px] uppercase font-mono-tech text-gray-400 mb-1">Status Layanan</div>
                            <x-badge :status="$service->service_status" />
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-gray-400 text-sm">Belum ada layanan terdaftar untuk pelanggan ini.</div>
                @endforelse
            </div>
        </div>

        {{-- Right Column: Invoices, Payments & Online Sessions --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Live Online status --}}
            <div class="bg-white border-2 border-[var(--ink)] overflow-hidden">
                <div class="px-4 py-3 border-b-2 border-[var(--ink)] flex items-center justify-between">
                    <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-700 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full {{ $onlineSessions->isNotEmpty() ? 'bg-[var(--good)] pulse-dot' : 'bg-gray-400' }}"></span>
                        Status PPPoE Saat Ini
                    </div>
                    <span class="font-mono-tech text-[9px] uppercase {{ $onlineSessions->isNotEmpty() ? 'bg-green-100 text-green-700 border-green-200' : 'bg-gray-100 text-gray-500 border-gray-200' }} px-2 py-0.5 border">
                        {{ $onlineSessions->isNotEmpty() ? 'Online' : 'Offline' }}
                    </span>
                </div>
                
                @if ($onlineSessions->isNotEmpty())
                    <div class="p-4 space-y-3 font-mono-tech text-xs">
                        @foreach ($onlineSessions as $session)
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                <div>
                                    <div class="text-[10px] uppercase text-gray-400 font-mono-tech">IP Address</div>
                                    <div class="font-bold text-gray-900">{{ $session->framedipaddress }}</div>
                                </div>
                                <div>
                                    <div class="text-[10px] uppercase text-gray-400 font-mono-tech">Login Sejak</div>
                                    <div class="text-gray-700">{{ $session->acctstarttime->format('d M Y H:i:s') }}</div>
                                </div>
                                <div>
                                    <div class="text-[10px] uppercase text-gray-400 font-mono-tech">Upload</div>
                                    <div class="text-blue-600 font-bold">&uarr; {{ number_format($session->acctinputoctets / 1048576, 2) }} MB</div>
                                </div>
                                <div>
                                    <div class="text-[10px] uppercase text-gray-400 font-mono-tech">Download</div>
                                    <div class="text-green-600 font-bold">&darr; {{ number_format($session->acctoutputoctets / 1048576, 2) }} MB</div>
                                </div>
                            </div>
                            <div class="pt-3 border-t border-gray-100 flex justify-end">
                                <form action="{{ route('network.disconnect', $session->radacctid) }}" method="POST" onsubmit="return confirm('Putus koneksi sesi online customer ini?')">
                                    @csrf
                                    <button type="submit" class="font-sans px-3 py-1 border-2 border-[var(--ink)] bg-red-500 text-white text-xs font-semibold hover:bg-red-600 transition">
                                        Disconnect Sesi
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-6 text-center text-gray-400 text-sm">Tidak ada sesi PPPoE yang aktif.</div>
                @endif
            </div>

            {{-- Invoices Card --}}
            <div class="bg-white border-2 border-[var(--ink)] overflow-hidden">
                <div class="px-4 py-3 border-b-2 border-[var(--ink)] font-mono-tech text-[10px] uppercase tracking-wide text-gray-500">Daftar Invoice / Tagihan</div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-[var(--paper)] text-gray-500 font-mono-tech text-[10px] uppercase tracking-wide border-b border-[var(--ink)]">
                            <tr>
                                <th class="p-3 text-left">No. Invoice</th>
                                <th class="p-3 text-left">Periode Tagihan</th>
                                <th class="p-3 text-left">Jatuh Tempo</th>
                                <th class="p-3 text-left">Jumlah</th>
                                <th class="p-3 text-left">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($customer->invoices as $invoice)
                                <tr class="hover:bg-[var(--paper)]">
                                    <td class="p-3 font-semibold text-gray-900 whitespace-nowrap">{{ $invoice->invoice_number }}</td>
                                    <td class="p-3 text-gray-600">{{ $invoice->billing_period }}</td>
                                    <td class="p-3 text-gray-500">{{ $invoice->due_date ? $invoice->due_date->format('d M Y') : '-' }}</td>
                                    <td class="p-3 font-mono-tech text-xs text-gray-900">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                                    <td class="p-3"><x-badge :status="$invoice->status" /></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-6 text-center text-gray-400">Belum ada data tagihan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Payments Card --}}
            <div class="bg-white border-2 border-[var(--ink)] overflow-hidden">
                <div class="px-4 py-3 border-b-2 border-[var(--ink)] font-mono-tech text-[10px] uppercase tracking-wide text-gray-500">Riwayat Pembayaran</div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-[var(--paper)] text-gray-500 font-mono-tech text-[10px] uppercase tracking-wide border-b border-[var(--ink)]">
                            <tr>
                                <th class="p-3 text-left">ID Transaksi</th>
                                <th class="p-3 text-left">No. Invoice</th>
                                <th class="p-3 text-left">Metode Gateway</th>
                                <th class="p-3 text-left">Waktu Bayar</th>
                                <th class="p-3 text-left">Jumlah</th>
                                <th class="p-3 text-left">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($payments as $payment)
                                <tr class="hover:bg-[var(--paper)]">
                                    <td class="p-3 font-mono-tech text-xs text-gray-900">{{ $payment->transaction_id ?? '-' }}</td>
                                    <td class="p-3 text-gray-600">{{ $payment->invoice->invoice_number ?? '-' }}</td>
                                    <td class="p-3 text-gray-500 uppercase font-mono-tech text-[10px]">{{ $payment->payment_gateway }}</td>
                                    <td class="p-3 text-gray-500">{{ $payment->paid_at ? $payment->paid_at->format('d M Y H:i') : '-' }}</td>
                                    <td class="p-3 font-mono-tech text-xs text-gray-900">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                    <td class="p-3"><x-badge :status="$payment->status" /></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-6 text-center text-gray-400">Belum ada riwayat pembayaran yang tercatat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>
</x-app-layout>
