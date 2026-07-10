<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Tiket Support</h2>
    </x-slot>

    <div class="p-4 sm:p-6 lg:p-8 space-y-4">

        @if (session('success'))
            <div class="rounded-md bg-emerald-50 text-emerald-700 text-sm px-4 py-3">{{ session('success') }}</div>
        @endif

        <div class="flex justify-end">
            <a href="{{ route('tickets.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-900 text-white text-sm rounded-md hover:bg-gray-700">
                Buat Tiket
            </a>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wide">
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
                            <tr class="hover:bg-gray-50">
                                <td class="p-3">{{ $ticket->customer->name ?? '-' }}</td>
                                <td class="p-3 text-gray-900 font-medium">{{ $ticket->subject }}</td>
                                <td class="p-3"><x-badge :status="$ticket->priority" /></td>
                                <td class="p-3"><x-badge :status="$ticket->status" /></td>
                                <td class="p-3 text-right">
                                    <a href="{{ route('tickets.edit', $ticket) }}" class="text-gray-600 hover:text-gray-900">Update</a>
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
