<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Tambah Pelanggan</h2>
    </x-slot>

    <div class="max-w-2xl bg-white border-2 border-[var(--ink)] p-5 sm:p-6">
        <form action="{{ route('customers.store') }}" method="POST" class="space-y-5">
            @csrf

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <x-input-label for="customer_code" value="Kode Pelanggan" />
                    <x-text-input id="customer_code" name="customer_code" class="block w-full" value="{{ old('customer_code') }}" required />
                    <x-input-error :messages="$errors->get('customer_code')" class="mt-1.5" />
                </div>

                <div>
                    <x-input-label for="name" value="Nama" />
                    <x-text-input id="name" name="name" class="block w-full" value="{{ old('name') }}" required />
                    <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
                </div>

                <div>
                    <x-input-label for="email" value="Email" />
                    <x-text-input id="email" name="email" type="email" class="block w-full" value="{{ old('email') }}" />
                    <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                </div>

                <div>
                    <x-input-label for="phone" value="Telepon" />
                    <x-text-input id="phone" name="phone" class="block w-full" value="{{ old('phone') }}" />
                    <x-input-error :messages="$errors->get('phone')" class="mt-1.5" />
                </div>
            </div>

            <div>
                <x-input-label for="address" value="Alamat" />
                <textarea id="address" name="address" rows="3" class="block w-full border-2 border-[var(--ink)] text-sm px-3 py-2 focus:outline-none focus:border-[var(--signal)]">{{ old('address') }}</textarea>
                <x-input-error :messages="$errors->get('address')" class="mt-1.5" />
            </div>

            <div class="max-w-xs">
                <x-input-label for="status" value="Status" />
                <select id="status" name="status" class="block w-full border-2 border-[var(--ink)] text-sm px-3 py-2 focus:outline-none focus:border-[var(--signal)]">
                    <option value="active">Active</option>
                    <option value="suspended">Suspended</option>
                    <option value="terminated">Terminated</option>
                </select>
                <x-input-error :messages="$errors->get('status')" class="mt-1.5" />
            </div>

            <div class="flex items-center gap-4 pt-2">
                <x-primary-button>Simpan</x-primary-button>
                <a href="{{ route('customers.index') }}" class="font-mono-tech text-xs uppercase tracking-wide text-gray-500 hover:text-gray-900">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
