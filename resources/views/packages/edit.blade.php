<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Paket Internet</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('packages.update', $package) }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="package_name" value="Nama Paket" />
                    <x-text-input id="package_name" name="package_name" class="mt-1 block w-full" value="{{ old('package_name', $package->package_name) }}" required />
                    <x-input-error :messages="$errors->get('package_name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="download_speed" value="Download Speed (Mbps)" />
                    <x-text-input id="download_speed" name="download_speed" type="number" class="mt-1 block w-full" value="{{ old('download_speed', $package->download_speed) }}" required />
                    <x-input-error :messages="$errors->get('download_speed')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="upload_speed" value="Upload Speed (Mbps)" />
                    <x-text-input id="upload_speed" name="upload_speed" type="number" class="mt-1 block w-full" value="{{ old('upload_speed', $package->upload_speed) }}" required />
                    <x-input-error :messages="$errors->get('upload_speed')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="price" value="Harga" />
                    <x-text-input id="price" name="price" type="number" step="0.01" class="mt-1 block w-full" value="{{ old('price', $package->price) }}" required />
                    <x-input-error :messages="$errors->get('price')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="radius_profile" value="Radius Profile" />
                    <x-text-input id="radius_profile" name="radius_profile" class="mt-1 block w-full" value="{{ old('radius_profile', $package->radius_profile) }}" />
                    <x-input-error :messages="$errors->get('radius_profile')" class="mt-2" />
                </div>

                <x-primary-button>Update</x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>
