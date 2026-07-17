<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Tiket Support</h2>
    </x-slot>

    <div class="space-y-4">

        @if (session('success'))
            <div class="border-2 border-[var(--good)] bg-green-50 text-green-700 text-sm px-4 py-3">{{ session('success') }}</div>
        @endif

        <div class="flex justify-end">
            <a href="{{ route('tickets.create') }}" class="inline-flex items-center px-4 py-2 border-2 border-[var(--ink)] bg-[var(--ink)] text-white text-sm font-medium hard-shadow-sm hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-0 active:translate-y-0 active:shadow-none transition">
                Buat Tiket
            </a>
        </div>

        <div class="bg-white border-2 border-[var(--ink)] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="border-b-2 border-[var(--ink)] font-mono-tech text-[11px] uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="p-3 text-left">Pelanggan</th>
                            <th class="p-3 text-left">Subjek</th>
                            <th class="p-3 text-left">Prioritas</th>
                            <th class="p-3 text-left">Status</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($tickets as $ticket)
                            <tr class="hover:bg-[var(--paper)]">
                                <td class="p-3">{{ $ticket->customer->name ?? '-' }}</td>
                                <td class="p-3 text-gray-900 font-medium">{{ $ticket->subject }}</td>
                                <td class="p-3"><x-badge :status="$ticket->priority" /></td>
                                <td class="p-3"><x-badge :status="$ticket->status" /></td>
                                <td class="p-3 text-right whitespace-nowrap">
                                    <a href="{{ route('tickets.edit', $ticket) }}" class="text-gray-600 hover:text-gray-900 font-medium">Update</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-gray-400">Belum ada tiket.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $tickets->links() }}
    </div>
</x-app-layout>