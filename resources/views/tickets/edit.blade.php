<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Update Tiket</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow mb-4">
                <p><strong>Pelanggan:</strong> {{ $ticket->customer->name ?? '-' }}</p>
                <p><strong>Subjek:</strong> {{ $ticket->subject }}</p>
                <p><strong>Deskripsi:</strong> {{ $ticket->description }}</p>
            </div>

            <form action="{{ route('tickets.update', $ticket) }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="priority" value="Prioritas" />
                    <select id="priority" name="priority" class="mt-1 block w-full border-gray-300 rounded">
                        @foreach (['low', 'medium', 'high'] as $priority)
                            <option value="{{ $priority }}" @selected($ticket->priority === $priority)>{{ $priority }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-input-label for="status" value="Status" />
                    <select id="status" name="status" class="mt-1 block w-full border-gray-300 rounded">
                        @foreach (['open', 'in_progress', 'closed'] as $status)
                            <option value="{{ $status }}" @selected($ticket->status === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <x-primary-button>Update</x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>
