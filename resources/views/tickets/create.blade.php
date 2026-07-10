<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Buat Tiket</h2>
    </x-slot>

    <div class="p-4 sm:p-6 lg:p-8">
        <div class="max-w-2xl bg-white rounded-lg border border-gray-200 p-6">
            <form action="{{ route('tickets.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <x-input-label for="customer_id" value="Pelanggan" />
                    <select id="customer_id" name="customer_id" class="mt-1 block w-full rounded-md border-gray-300 text-sm" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->customer_code }} - {{ $customer->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('customer_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="subject" value="Subjek" />
                    <x-text-input id="subject" name="subject" class="mt-1 block w-full" value="{{ old('subject') }}" required />
                    <x-input-error :messages="$errors->get('subject')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="description" value="Deskripsi" />
                    <textarea id="description" name="description" rows="4" class="mt-1 block w-full rounded-md border-gray-300 text-sm" required>{{ old('description') }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <div class="max-w-xs">
                    <x-input-label for="priority" value="Prioritas" />
                    <select id="priority" name="priority" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                    </select>
                    <x-input-error :messages="$errors->get('priority')" class="mt-2" />
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <x-primary-button>Simpan</x-primary-button>
                    <a href="{{ route('tickets.index') }}" class="text-sm text-gray-500 hover:text-gray-800">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
