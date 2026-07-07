<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tiket Gangguan Saya</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="mb-4 p-4 bg-primary-50 text-primary-800 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white p-6 rounded shadow">
                <h3 class="font-semibold mb-4">Buat Tiket Baru</h3>
                <form action="{{ route('portal.tickets.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="subject" value="Subjek" />
                        <x-text-input id="subject" name="subject" class="mt-1 block w-full" required />
                        <x-input-error :messages="$errors->get('subject')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description" value="Deskripsi Kendala" />
                        <textarea id="description" name="description" class="mt-1 block w-full border-gray-300 rounded" rows="4" required></textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="priority" value="Prioritas" />
                        <select id="priority" name="priority" class="mt-1 block w-full border-gray-300 rounded">
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>

                    <x-primary-button>Kirim Tiket</x-primary-button>
                </form>
            </div>

            <div class="bg-white shadow rounded overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Subjek</th>
                            <th class="p-3">Prioritas</th>
                            <th class="p-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tickets as $ticket)
                            <tr class="border-t">
                                <td class="p-3">{{ $ticket->subject }}</td>
                                <td class="p-3">{{ $ticket->priority }}</td>
                                <td class="p-3">{{ $ticket->status }}</td>
                            </tr>
                        @empty
                            <tr><td class="p-3" colspan="3">Belum ada tiket.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
