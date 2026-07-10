<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Edit Paket Internet</h2>
    </x-slot>

    <div class="max-w-2xl bg-white border-2 border-[var(--ink)] p-5 sm:p-6">
        <form action="{{ route('packages.update', $package) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <x-input-label for="package_name" value="Nama Paket" />
                <x-text-input id="package_name" name="package_name" class="block w-full" value="{{ old('package_name', $package->package_name) }}" required />
                <x-input-error :messages="$errors->get('package_name')" class="mt-1.5" />
            </div>

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <x-input-label for="download_speed" value="Download (Mbps)" />
                    <x-text-input id="download_speed" name="download_speed" type="number" class="block w-full" value="{{ old('download_speed', $package->download_speed) }}" required />
                    <x-input-error :messages="$errors->get('download_speed')" class="mt-1.5" />
                </div>

                <div>
                    <x-input-label for="upload_speed" value="Upload (Mbps)" />
                    <x-text-input id="upload_speed" name="upload_speed" type="number" class="block w-full" value="{{ old('upload_speed', $package->upload_speed) }}" required />
                    <x-input-error :messages="$errors->get('upload_speed')" class="mt-1.5" />
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <x-input-label for="price" value="Harga" />
                    <x-text-input id="price" name="price" type="number" step="0.01" class="block w-full" value="{{ old('price', $package->price) }}" required />
                    <x-input-error :messages="$errors->get('price')" class="mt-1.5" />
                </div>

                <div>
                    <x-input-label for="radius_profile" value="Radius Profile" />
                    <x-text-input id="radius_profile" name="radius_profile" class="block w-full" value="{{ old('radius_profile', $package->radius_profile) }}" />
                    <x-input-error :messages="$errors->get('radius_profile')" class="mt-1.5" />
                </div>
            </div>

            <div class="flex items-center gap-4 pt-2">
                <x-primary-button>Update</x-primary-button>
                <a href="{{ route('packages.index') }}" class="font-mono-tech text-xs uppercase tracking-wide text-gray-500 hover:text-gray-900">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>