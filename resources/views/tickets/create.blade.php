<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Buat Tiket</h2>
    </x-slot>

    <div class="max-w-2xl bg-white border-2 border-[var(--ink)] p-5 sm:p-6">
        <form action="{{ route('tickets.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <x-input-label for="customer_id" value="Pelanggan" />
                <select id="customer_id" name="customer_id" class="block w-full border-2 border-[var(--ink)] text-sm focus:ring-0 focus:border-[var(--ink)]" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}">{{ $customer->customer_code }} - {{ $customer->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('customer_id')" class="mt-1.5" />
            </div>

            <div>
                <x-input-label for="subject" value="Subjek" />
                <x-text-input id="subject" name="subject" class="block w-full" value="{{ old('subject') }}" required />
                <x-input-error :messages="$errors->get('subject')" class="mt-1.5" />
            </div>

            <div>
                <x-input-label for="description" value="Deskripsi" />
                <textarea id="description" name="description" rows="4" class="block w-full border-2 border-[var(--ink)] text-sm focus:ring-0 focus:border-[var(--ink)]" required>{{ old('description') }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-1.5" />
            </div>

            <div class="max-w-xs">
                <x-input-label for="priority" value="Prioritas" />
                <select id="priority" name="priority" class="block w-full border-2 border-[var(--ink)] text-sm focus:ring-0 focus:border-[var(--ink)]">
                    <option value="low">Low</option>
                    <option value="medium">Medium</option>
                    <option value="high">High</option>
                </select>
                <x-input-error :messages="$errors->get('priority')" class="mt-1.5" />
            </div>

            <div class="flex items-center gap-4 pt-2">
                <x-primary-button>Simpan</x-primary-button>
                <a href="{{ route('tickets.index') }}" class="font-mono-tech text-xs uppercase tracking-wide text-gray-500 hover:text-gray-900">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>