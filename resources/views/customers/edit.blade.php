<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Pelanggan</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('customers.update', $customer) }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="customer_code" value="Kode Pelanggan" />
                    <x-text-input id="customer_code" name="customer_code" class="mt-1 block w-full" value="{{ old('customer_code', $customer->customer_code) }}" required />
                    <x-input-error :messages="$errors->get('customer_code')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="name" value="Nama" />
                    <x-text-input id="name" name="name" class="mt-1 block w-full" value="{{ old('name', $customer->name) }}" required />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="email" value="Email" />
                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" value="{{ old('email', $customer->email) }}" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="phone" value="Telepon" />
                    <x-text-input id="phone" name="phone" class="mt-1 block w-full" value="{{ old('phone', $customer->phone) }}" />
                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="address" value="Alamat" />
                    <textarea id="address" name="address" class="mt-1 block w-full border-gray-300 rounded">{{ old('address', $customer->address) }}</textarea>
                    <x-input-error :messages="$errors->get('address')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="status" value="Status" />
                    <select id="status" name="status" class="mt-1 block w-full border-gray-300 rounded">
                        @foreach (['active', 'suspended', 'terminated'] as $status)
                            <option value="{{ $status }}" @selected(old('status', $customer->status) === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('status')" class="mt-2" />
                </div>

                <x-primary-button>Update</x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>
