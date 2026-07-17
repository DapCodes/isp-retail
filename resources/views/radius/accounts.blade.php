<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">PPPoE Accounts (RADIUS)</h2>
    </x-slot>

    <div class="space-y-4">
        <div class="bg-white border-2 border-[var(--ink)] overflow-hidden">
            <div class="px-4 py-3 border-b-2 border-[var(--ink)] font-mono-tech text-[11px] uppercase tracking-wide text-gray-500">
                Daftar Akun terdaftar di Radcheck
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-[var(--paper)] text-gray-500 font-mono-tech text-[10px] uppercase tracking-wide border-b border-[var(--ink)]">
                        <tr>
                            <th class="p-3 text-left">Username</th>
                            <th class="p-3 text-left">Password (RADIUS)</th>
                            <th class="p-3 text-left">Paket / Profile</th>
                            <th class="p-3 text-left">Customer</th>
                            <th class="p-3 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-mono-tech text-xs">
                        @forelse ($accounts as $account)
                            <tr class="hover:bg-[var(--paper)]">
                                <td class="p-3 font-bold text-gray-900 whitespace-nowrap">{{ $account->username }}</td>
                                <td class="p-3 whitespace-nowrap">
                                    <div x-data="{ show: false }" class="flex items-center gap-2">
                                        <span x-text="show ? '{{ $account->radius_password ?? $account->password }}' : '••••••••'" class="font-bold text-gray-700"></span>
                                        <button @click="show = !show" class="text-gray-400 hover:text-[var(--signal)] focus:outline-none transition-colors" title="Toggle Password">
                                            <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            <svg x-show="show" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                            </svg>
                                        </button>
                                        @if(!$account->radius_password)
                                            <span class="text-[9px] uppercase font-mono-tech bg-red-100 text-red-700 px-1.5 py-0.2 ml-1" title="Account exists in DB but is not active in FreeRADIUS">Not Sync</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="p-3 font-sans text-sm text-gray-700 whitespace-nowrap">
                                    {{ $account->package->package_name ?? '-' }}
                                    <span class="text-xs text-[var(--signal)] font-mono-tech">({{ $account->package->radius_profile ?? 'No Profile' }})</span>
                                </td>
                                <td class="p-3 font-sans text-sm text-gray-900 whitespace-nowrap">
                                    <a href="{{ route('customers.show', $account->customer_id) }}" class="underline hover:text-[var(--signal)]">
                                        {{ $account->customer->name ?? '-' }}
                                    </a>
                                </td>
                                <td class="p-3 font-sans text-sm"><x-badge :status="$account->service_status" /></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-gray-400 font-sans">Belum ada akun PPPoE terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $accounts->links() }}
    </div>
</x-app-layout>
