<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tiket Support</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-primary-50 text-primary-800 rounded">{{ session('success') }}</div>
            @endif

            <a href="{{ route('tickets.create') }}" class="inline-block mb-4 px-4 py-2 bg-gray-800 text-white rounded">+ Buat Tiket</a>

            <div class="bg-white shadow rounded overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Pelanggan</th>
                            <th class="p-3">Subjek</th>
                            <th class="p-3">Prioritas</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tickets as $ticket)
                            <tr class="border-t">
                                <td class="p-3">{{ $ticket->customer->name ?? '-' }}</td>
                                <td class="p-3">{{ $ticket->subject }}</td>
                                <td class="p-3">{{ $ticket->priority }}</td>
                                <td class="p-3">{{ $ticket->status }}</td>
                                <td class="p-3">
                                    <a href="{{ route('tickets.edit', $ticket) }}" class="text-blue-600">Update</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $tickets->links() }}</div>
        </div>
    </div>
</x-app-layout>
