<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Registrasi Layanan Internet</h2>
    </x-slot>

    <div class="max-w-2xl bg-white border-2 border-[var(--ink)] p-5 sm:p-6">
        <form action="{{ route('services.store') }}" method="POST" class="space-y-5">
            @csrf

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <x-input-label for="customer_id" value="Pilih Customer" />
                    <select id="customer_id" name="customer_id" class="block w-full border-2 border-[var(--ink)] text-sm px-3 py-2 focus:outline-none focus:border-[var(--signal)]" required>
                        <option value="">-- Pilih Customer --</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>
                                {{ $customer->name }} ({{ $customer->customer_code }})
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('customer_id')" class="mt-1.5" />
                </div>

                <div>
                    <x-input-label for="package_id" value="Pilih Paket Internet" />
                    <select id="package_id" name="package_id" class="block w-full border-2 border-[var(--ink)] text-sm px-3 py-2 focus:outline-none focus:border-[var(--signal)]" required>
                        <option value="">-- Pilih Paket --</option>
                        @foreach ($packages as $package)
                            <option value="{{ $package->id }}" @selected(old('package_id') == $package->id)>
                                {{ $package->package_name }} (Rp {{ number_format($package->price, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('package_id')" class="mt-1.5" />
                </div>

                <div>
                    <x-input-label for="username" value="Username PPPoE" />
                    <x-text-input id="username" name="username" class="block w-full font-mono" value="{{ old('username') }}" placeholder="contoh: daffa01" required />
                    <x-input-error :messages="$errors->get('username')" class="mt-1.5" />
                </div>

                <div>
                    <x-input-label for="password" value="Password PPPoE" />
                    <x-text-input id="password" name="password" class="block w-full font-mono" value="{{ old('password') }}" placeholder="minimal 4 karakter" required />
                    <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                </div>

                <div>
                    <x-input-label for="start_date" value="Tanggal Mulai" />
                    <input type="date" id="start_date" name="start_date" value="{{ old('start_date', date('Y-m-d')) }}" class="block w-full border-2 border-[var(--ink)] text-sm px-3 py-2 focus:outline-none focus:border-[var(--signal)]" required>
                    <x-input-error :messages="$errors->get('start_date')" class="mt-1.5" />
                </div>

                <div>
                    <x-input-label for="due_date" value="Tanggal Jatuh Tempo" />
                    <input type="date" id="due_date" name="due_date" value="{{ old('due_date', date('Y-m-d', strtotime('+30 days'))) }}" class="block w-full border-2 border-[var(--ink)] text-sm px-3 py-2 focus:outline-none focus:border-[var(--signal)]">
                    <x-input-error :messages="$errors->get('due_date')" class="mt-1.5" />
                </div>
            </div>

            <div class="max-w-xs">
                <x-input-label for="service_status" value="Status Layanan" />
                <select id="service_status" name="service_status" class="block w-full border-2 border-[var(--ink)] text-sm px-3 py-2 focus:outline-none focus:border-[var(--signal)]">
                    <option value="active" @selected(old('service_status') === 'active')>Active</option>
                    <option value="suspended" @selected(old('service_status') === 'suspended')>Suspended</option>
                    <option value="terminated" @selected(old('service_status') === 'terminated')>Terminated</option>
                </select>
                <x-input-error :messages="$errors->get('service_status')" class="mt-1.5" />
            </div>

            <div class="flex items-center gap-4 pt-2">
                <x-primary-button>Simpan Layanan</x-primary-button>
                <a href="{{ route('services.index') }}" class="font-mono-tech text-xs uppercase tracking-wide text-gray-500 hover:text-gray-900">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
