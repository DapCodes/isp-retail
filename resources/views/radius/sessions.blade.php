<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Sesi PPPoE Aktif</h2>
    </x-slot>

    <div class="space-y-4">
        @if (session('success'))
            <div class="border-2 border-[var(--good)] bg-green-50 text-green-700 text-sm px-4 py-3">{{ session('success') }}</div>
        @endif

        <div class="bg-white border-2 border-[var(--ink)] overflow-hidden">
            <div class="px-4 py-3 border-b-2 border-[var(--ink)] flex items-center justify-between">
                <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-700 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-[var(--good)] pulse-dot"></span>
                    Sesi Online Saat Ini
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-[var(--paper)] text-gray-500 font-mono-tech text-[10px] uppercase tracking-wide border-b border-[var(--ink)]">
                        <tr>
                            <th class="p-3 text-left">Username</th>
                            <th class="p-3 text-left">IP Address</th>
                            <th class="p-3 text-left">NAS IP</th>
                            <th class="p-3 text-left">Online Sejak</th>
                            <th class="p-3 text-left">Durasi Sesi</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-mono-tech text-xs">
                        @forelse ($sessions as $session)
                            @php
                                $seconds = now()->diffInSeconds($session->acctstarttime);
                                $hours = floor($seconds / 3600);
                                $mins = floor(($seconds - ($hours * 3600)) / 60);
                                $secs = $seconds % 60;
                                $duration = sprintf('%02d:%02d:%02d', $hours, $mins, $secs);
                            @endphp
                            <tr class="hover:bg-[var(--paper)]">
                                <td class="p-3 font-bold text-gray-900 whitespace-nowrap">{{ $session->username }}</td>
                                <td class="p-3 text-gray-700">{{ $session->framedipaddress }}</td>
                                <td class="p-3 text-gray-500">{{ $session->nasipaddress }} (Port {{ $session->nasportid }})</td>
                                <td class="p-3 text-gray-500">{{ $session->acctstarttime->format('d M Y H:i:s') }}</td>
                                <td class="p-3 text-gray-900 font-bold">{{ $duration }}</td>
                                <td class="p-3 text-right whitespace-nowrap font-sans text-sm">
                                    <form action="{{ route('radius.sessions.disconnect', $session->radacctid) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin memutuskan paksa koneksi user ini?')">
                                        @csrf
                                        <button type="submit" class="text-red-500 hover:text-red-700 font-medium">Disconnect</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-gray-400 font-sans">Tidak ada sesi PPPoE yang aktif saat ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $sessions->links() }}
    </div>
</x-app-layout>
