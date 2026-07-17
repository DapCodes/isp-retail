<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Riwayat Penggunaan (RADIUS)</h2>
    </x-slot>

    <div class="space-y-4">
        <div class="bg-white border-2 border-[var(--ink)] overflow-hidden">
            <div class="px-4 py-3 border-b-2 border-[var(--ink)] font-mono-tech text-[11px] uppercase tracking-wide text-gray-500">
                Log Riwayat Sesi & Traffic (Radacct)
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-[var(--paper)] text-gray-500 font-mono-tech text-[10px] uppercase tracking-wide border-b border-[var(--ink)]">
                        <tr>
                            <th class="p-3 text-left">Username</th>
                            <th class="p-3 text-left">Waktu Mulai</th>
                            <th class="p-3 text-left">Waktu Selesai</th>
                            <th class="p-3 text-left">Durasi</th>
                            <th class="p-3 text-left">Upload</th>
                            <th class="p-3 text-left">Download</th>
                            <th class="p-3 text-left">Terminate Cause</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-mono-tech text-xs">
                        @forelse ($history as $session)
                            @php
                                $seconds = $session->acctsessiontime;
                                $hours = floor($seconds / 3600);
                                $mins = floor(($seconds - ($hours * 3600)) / 60);
                                $secs = $seconds % 60;
                                $duration = sprintf('%02d:%02d:%02d', $hours, $mins, $secs);
                            @endphp
                            <tr class="hover:bg-[var(--paper)]">
                                <td class="p-3 font-bold text-gray-900 whitespace-nowrap">{{ $session->username }}</td>
                                <td class="p-3 text-gray-500 whitespace-nowrap">{{ $session->acctstarttime ? $session->acctstarttime->format('d M Y H:i:s') : '-' }}</td>
                                <td class="p-3 text-gray-500 whitespace-nowrap">
                                    {{ $session->acctstoptime ? $session->acctstoptime->format('d M Y H:i:s') : 'Masih Aktif (Online)' }}
                                </td>
                                <td class="p-3 text-gray-900 whitespace-nowrap">{{ $duration }}</td>
                                <td class="p-3 text-blue-600 whitespace-nowrap">&uarr; {{ number_format($session->acctinputoctets / 1048576, 2) }} MB</td>
                                <td class="p-3 text-green-600 whitespace-nowrap">&darr; {{ number_format($session->acctoutputoctets / 1048576, 2) }} MB</td>
                                <td class="p-3 text-gray-400 whitespace-nowrap">{{ $session->acctterminatecause ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-6 text-center text-gray-400 font-sans">Tidak ada catatan riwayat sesi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $history->links() }}
    </div>
</x-app-layout>
