<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Authentication Logs (RADIUS)</h2>
    </x-slot>

    <div class="space-y-4">
        <div class="bg-white border-2 border-[var(--ink)] overflow-hidden">
            <div class="px-4 py-3 border-b-2 border-[var(--ink)] font-mono-tech text-[11px] uppercase tracking-wide text-gray-500">
                Log Upaya Autentikasi PPPoE (Radpostauth)
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-[var(--paper)] text-gray-500 font-mono-tech text-[10px] uppercase tracking-wide border-b border-[var(--ink)]">
                        <tr>
                            <th class="p-3 text-left">Username</th>
                            <th class="p-3 text-left">Password / Input</th>
                            <th class="p-3 text-left">Status Respon</th>
                            <th class="p-3 text-left">Waktu Kejadian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-mono-tech text-xs">
                        @forelse ($logs as $log)
                            <tr class="hover:bg-[var(--paper)]">
                                <td class="p-3 font-bold text-gray-900 whitespace-nowrap">{{ $log->username }}</td>
                                <td class="p-3 text-gray-500 whitespace-nowrap">{{ $log->pass }}</td>
                                <td class="p-3 whitespace-nowrap">
                                    @if ($log->reply === 'Access-Accept')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 border-2 border-[var(--ink)] bg-green-100 text-green-700 font-mono-tech text-[9px] uppercase font-bold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[var(--good)]"></span>
                                            Accepted
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 border-2 border-[var(--ink)] bg-red-100 text-red-700 font-mono-tech text-[9px] uppercase font-bold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                            Rejected
                                        </span>
                                    @endif
                                </td>
                                <td class="p-3 text-gray-500 whitespace-nowrap">{{ $log->authdate ? $log->authdate->format('d M Y H:i:s') : '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-6 text-center text-gray-400 font-sans">Tidak ada catatan log autentikasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $logs->links() }}
    </div>
</x-app-layout>
