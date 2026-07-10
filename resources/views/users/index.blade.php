<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">User Management</h2>
    </x-slot>

    <div class="p-4 sm:p-6 lg:p-8 space-y-4">

        @if (session('success'))
            <div class="rounded-md bg-emerald-50 text-emerald-700 text-sm px-4 py-3">{{ session('success') }}</div>
        @endif

        <div class="flex justify-end">
            <a href="{{ route('users.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-900 text-white text-sm rounded-md hover:bg-gray-700">
                Tambah User
            </a>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wide">
                        <tr>
                            <th class="p-3 text-left">Nama</th>
                            <th class="p-3 text-left hidden sm:table-cell">Email</th>
                            <th class="p-3 text-left">Role</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($users as $user)
                            <tr class="hover:bg-gray-50">
                                <td class="p-3 font-medium text-gray-900">{{ $user->name }}</td>
                                <td class="p-3 hidden sm:table-cell text-gray-500">{{ $user->email }}</td>
                                <td class="p-3 text-gray-500">{{ $user->roles->pluck('name')->join(', ') }}</td>
                                <td class="p-3 text-right whitespace-nowrap">
                                    <a href="{{ route('users.edit', $user) }}" class="text-gray-600 hover:text-gray-900">Edit</a>
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ml-3 text-red-500 hover:text-red-700">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-6 text-center text-gray-400">Belum ada user.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $users->links() }}
    </div>
</x-app-layout>
