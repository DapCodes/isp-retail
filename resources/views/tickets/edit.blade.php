<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Update Tiket</h2>
    </x-slot>

    <div class="max-w-2xl space-y-4">
        <div class="bg-white border-2 border-[var(--ink)] p-5 sm:p-6 space-y-1 text-sm">
            <div><span class="font-mono-tech text-[11px] uppercase tracking-wide text-gray-500">Pelanggan:</span> {{ $ticket->customer->name ?? '-' }}</div>
            <div><span class="font-mono-tech text-[11px] uppercase tracking-wide text-gray-500">Subjek:</span> {{ $ticket->subject }}</div>
            <div><span class="font-mono-tech text-[11px] uppercase tracking-wide text-gray-500">Deskripsi:</span> {{ $ticket->description }}</div>
        </div>

        <div class="bg-white border-2 border-[var(--ink)] p-5 sm:p-6">
            <form action="{{ route('tickets.update', $ticket) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <x-input-label for="priority" value="Prioritas" />
                        <select id="priority" name="priority" class="block w-full border-2 border-[var(--ink)] text-sm focus:ring-0 focus:border-[var(--ink)]">
                            @foreach (['low', 'medium', 'high'] as $priority)
                                <option value="{{ $priority }}" @selected($ticket->priority === $priority)>{{ $priority }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <x-input-label for="status" value="Status" />
                        <select id="status" name="status" class="block w-full border-2 border-[var(--ink)] text-sm focus:ring-0 focus:border-[var(--ink)]">
                            @foreach (['open', 'in_progress', 'closed'] as $status)
                                <option value="{{ $status }}" @selected($ticket->status === $status)>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex items-center gap-4 pt-2">
                    <x-primary-button>Update</x-primary-button>
                    <a href="{{ route('tickets.index') }}" class="font-mono-tech text-xs uppercase tracking-wide text-gray-500 hover:text-gray-900">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>