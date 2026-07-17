<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Edit Layanan Internet</h2>
    </x-slot>

    <div class="max-w-2xl bg-white border-2 border-[var(--ink)] p-5 sm:p-6">
        <form action="{{ route('services.update', $service) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <x-input-label for="customer_id" value="Pilih Customer" />
                    <select id="customer_id" name="customer_id" class="block w-full border-2 border-[var(--ink)] text-sm px-3 py-2 focus:outline-none focus:border-[var(--signal)]" required>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" @selected(old('customer_id', $service->customer_id) == $customer->id)>
                                {{ $customer->name }} ({{ $customer->customer_code }})
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('customer_id')" class="mt-1.5" />
                </div>

                <div>
                    <x-input-label for="package_id" value="Pilih Paket Internet" />
                    <select id="package_id" name="package_id" class="block w-full border-2 border-[var(--ink)] text-sm px-3 py-2 focus:outline-none focus:border-[var(--signal)]" required>
                        @foreach ($packages as $package)
                            <option value="{{ $package->id }}" @selected(old('package_id', $service->package_id) == $package->id)>
                                {{ $package->package_name }} (Rp {{ number_format($package->price, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('package_id')" class="mt-1.5" />
                </div>

                <div>
                    <x-input-label for="username" value="Username PPPoE" />
                    <x-text-input id="username" name="username" class="block w-full font-mono" value="{{ old('username', $service->username) }}" required />
                    <x-input-error :messages="$errors->get('username')" class="mt-1.5" />
                </div>

                <div>
                    <x-input-label for="password" value="Password PPPoE" />
                    <x-text-input id="password" name="password" class="block w-full font-mono" value="{{ old('password', $service->password) }}" required />
                    <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                </div>

                <div>
                    <x-input-label for="start_date" value="Tanggal Mulai" />
                    <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $service->start_date ? $service->start_date->format('Y-m-d') : date('Y-m-d')) }}" class="block w-full border-2 border-[var(--ink)] text-sm px-3 py-2 focus:outline-none focus:border-[var(--signal)]" required>
                    <x-input-error :messages="$errors->get('start_date')" class="mt-1.5" />
                </div>

                <div>
                    <x-input-label for="due_date" value="Tanggal Jatuh Tempo" />
                    <input type="date" id="due_date" name="due_date" value="{{ old('due_date', $service->due_date ? $service->due_date->format('Y-m-d') : '') }}" class="block w-full border-2 border-[var(--ink)] text-sm px-3 py-2 focus:outline-none focus:border-[var(--signal)]">
                    <x-input-error :messages="$errors->get('due_date')" class="mt-1.5" />
                </div>
            </div>

            <div class="max-w-xs">
                <x-input-label for="service_status" value="Status Layanan" />
                <select id="service_status" name="service_status" class="block w-full border-2 border-[var(--ink)] text-sm px-3 py-2 focus:outline-none focus:border-[var(--signal)]">
                    @foreach (['active', 'suspended', 'terminated'] as $statusOption)
                        <option value="{{ $statusOption }}" @selected(old('service_status', $service->service_status) === $statusOption)>{{ ucfirst($statusOption) }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('service_status')" class="mt-1.5" />
            </div>

            <div class="flex items-center gap-4 pt-2">
                <x-primary-button>Update Layanan</x-primary-button>
                <a href="{{ route('services.index') }}" class="font-mono-tech text-xs uppercase tracking-wide text-gray-500 hover:text-gray-900">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
