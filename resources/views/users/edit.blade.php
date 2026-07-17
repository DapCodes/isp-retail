<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Edit User</h2>
    </x-slot>

    <div class="max-w-2xl bg-white border-2 border-[var(--ink)] p-5 sm:p-6">
        <form action="{{ route('users.update', $user) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <x-input-label for="name" value="Nama" />
                <x-text-input id="name" name="name" class="block w-full" value="{{ old('name', $user->name) }}" required />
                <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
            </div>

            <div>
                <x-input-label for="email" value="Email" />
                <x-text-input id="email" name="email" type="email" class="block w-full" value="{{ old('email', $user->email) }}" required />
                <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
            </div>

            <div class="max-w-xs">
                <x-input-label for="role" value="Role" />
                <select id="role" name="role" class="block w-full border-2 border-[var(--ink)] text-sm focus:ring-0 focus:border-[var(--ink)]" required>
                    @foreach ($roles as $role)
                        <option value="{{ $role->name }}" @selected($user->hasRole($role->name))>{{ $role->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('role')" class="mt-1.5" />
            </div>

            <div class="flex items-center gap-4 pt-2">
                <x-primary-button>Update</x-primary-button>
                <a href="{{ route('users.index') }}" class="font-mono-tech text-xs uppercase tracking-wide text-gray-500 hover:text-gray-900">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>