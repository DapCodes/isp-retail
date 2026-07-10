<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Tiket Gangguan Saya</h2>
    </x-slot>

    <div class="space-y-6 max-w-2xl">

        @if (session('success'))
            <div class="border-2 border-[var(--good)] bg-green-50 text-green-700 text-sm px-4 py-3">{{ session('success') }}</div>
        @endif

        <div class="bg-white border-2 border-[var(--ink)] p-5 sm:p-6">
            <div class="font-mono-tech text-[11px] uppercase tracking-wide text-gray-500 mb-4">Buat Tiket Baru</div>
            <form action="{{ route('portal.tickets.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <x-input-label for="subject" value="Subjek" />
                    <x-text-input id="subject" name="subject" class="block w-full" required />
                    <x-input-error :messages="$errors->get('subject')" class="mt-1.5" />
                </div>

                <div>
                    <x-input-label for="description" value="Deskripsi Kendala" />
                    <textarea id="description" name="description" rows="4" class="block w-full border-2 border-[var(--ink)] text-sm px-3 py-2 focus:outline-none focus:border-[var(--signal)]" required></textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-1.5" />
                </div>

                <div class="max-w-xs">
                    <x-input-label for="priority" value="Prioritas" />
                    <select id="priority" name="priority" class="block w-full border-2 border-[var(--ink)] text-sm px-3 py-2 focus:outline-none focus:border-[var(--signal)]">
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>

                <x-primary-button>Kirim Tiket</x-primary-button>
            </form>
        </div>

        <div class="bg-white border-2 border-[var(--ink)] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="border-b-2 border-[var(--ink)] font-mono-tech text-[11px] uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="p-3 text-left">Subjek</th>
                            <th class="p-3 text-left">Prioritas</th>
                            <th class="p-3 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($tickets as $ticket)
                            <tr>
                                <td class="p-3 text-gray-900">{{ $ticket->subject }}</td>
                                <td class="p-3"><x-badge :status="$ticket->priority" /></td>
                                <td class="p-3"><x-badge :status="$ticket->status" /></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="p-6 text-center text-gray-400">Belum ada tiket.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>