<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Network Monitoring</h2>
    </x-slot>

    <div class="space-y-6">

        @if (session('success'))
            <div class="border-2 border-[var(--good)] bg-green-50 text-green-700 text-sm px-4 py-3">{{ session('success') }}</div>
        @endif

        <div class="bg-white border-2 border-[var(--ink)] overflow-hidden">
            <div class="px-4 py-3 border-b-2 border-[var(--ink)] flex items-center gap-2 font-mono-tech text-[11px] uppercase tracking-wide text-gray-500">
                <span class="w-1.5 h-1.5 rounded-full bg-[var(--good)] pulse-dot"></span>
                Sesi Online ({{ $onlineSessions->count() }})
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-[var(--paper)] text-gray-500 font-mono-tech text-[10px] uppercase tracking-wide">
                        <tr>
                            <th class="p-3 text-left">Username</th>
                            <th class="p-3 text-left hidden sm:table-cell">NAS IP</th>
                            <th class="p-3 text-left hidden md:table-cell">Mulai</th>
                            <th class="p-3 text-left">Traffic</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($onlineSessions as $session)
                            <tr class="hover:bg-[var(--paper)]">
                                <td class="p-3 font-medium text-gray-900 whitespace-nowrap">{{ $session->username }}</td>
                                <td class="p-3 hidden sm:table-cell text-gray-500">{{ $session->nasipaddress }}</td>
                                <td class="p-3 hidden md:table-cell text-gray-500">{{ $session->acctstarttime }}</td>
                                <td class="p-3 text-gray-500 whitespace-nowrap font-mono-tech text-xs">
                                    &darr; {{ number_format($session->acctinputoctets / 1048576, 1) }} MB
                                    &nbsp;&uarr; {{ number_format($session->acctoutputoctets / 1048576, 1) }} MB
                                </td>
                                <td class="p-3 text-right">
                                    <form action="{{ route('network.disconnect', $session) }}" method="POST" onsubmit="return confirm('Putus sesi pelanggan ini?')">
                                        @csrf
                                        <button type="submit" class="text-red-500 hover:text-red-700 font-medium">Disconnect</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-gray-400">Tidak ada sesi online.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white border-2 border-[var(--ink)] overflow-hidden">
            <div class="px-4 py-3 border-b-2 border-[var(--ink)] font-mono-tech text-[11px] uppercase tracking-wide text-gray-500">Riwayat Sesi</div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-[var(--paper)] text-gray-500 font-mono-tech text-[10px] uppercase tracking-wide">
                        <tr>
                            <th class="p-3 text-left">Username</th>
                            <th class="p-3 text-left hidden sm:table-cell">NAS IP</th>
                            <th class="p-3 text-left hidden md:table-cell">Mulai</th>
                            <th class="p-3 text-left hidden md:table-cell">Selesai</th>
                            <th class="p-3 text-left">Terminate Cause</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($recentSessions as $session)
                            <tr>
                                <td class="p-3">{{ $session->username }}</td>
                                <td class="p-3 hidden sm:table-cell text-gray-500">{{ $session->nasipaddress }}</td>
                                <td class="p-3 hidden md:table-cell text-gray-500">{{ $session->acctstarttime }}</td>
                                <td class="p-3 hidden md:table-cell text-gray-500">{{ $session->acctstoptime }}</td>
                                <td class="p-3 text-gray-500">{{ $session->acctterminatecause }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-gray-400">Belum ada riwayat sesi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3 border-t-2 border-[var(--ink)]">{{ $recentSessions->links() }}</div>
        </div>
    </div>
</x-app-layout>