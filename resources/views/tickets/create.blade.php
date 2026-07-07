<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Buat Tiket</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('tickets.store') }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
                @csrf

                <div>
                    <x-input-label for="customer_id" value="Pelanggan" />
                    <select id="customer_id" name="customer_id" class="mt-1 block w-full border-gray-300 rounded" required>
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
                    <textarea id="description" name="description" class="mt-1 block w-full border-gray-300 rounded" rows="4" required>{{ old('description') }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="priority" value="Prioritas" />
                    <select id="priority" name="priority" class="mt-1 block w-full border-gray-300 rounded">
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                    </select>
                    <x-input-error :messages="$errors->get('priority')" class="mt-2" />
                </div>

                <x-primary-button>Simpan</x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>
