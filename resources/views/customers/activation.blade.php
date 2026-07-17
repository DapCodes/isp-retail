<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Aktivasi Customer</h2>
    </x-slot>

    <div class="space-y-4">
        @if (session('success'))
            <div class="border-2 border-[var(--good)] bg-green-50 text-green-700 text-sm px-4 py-3">{{ session('success') }}</div>
        @endif

        <div class="bg-white border-2 border-[var(--ink)] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="border-b-2 border-[var(--ink)] font-mono-tech text-[11px] uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="p-3 text-left">Kode</th>
                            <th class="p-3 text-left">Nama</th>
                            <th class="p-3 text-left hidden sm:table-cell">Telepon</th>
                            <th class="p-3 text-left">Status</th>
                            <th class="p-3 text-right">Aksi Aktivasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($customers as $customer)
                            <tr class="hover:bg-[var(--paper)]">
                                <td class="p-3 font-medium text-gray-900 whitespace-nowrap">
                                    <a href="{{ route('customers.show', $customer) }}" class="underline hover:text-[var(--signal)]">
                                        {{ $customer->customer_code }}
                                    </a>
                                </td>
                                <td class="p-3">
                                    <a href="{{ route('customers.show', $customer) }}" class="font-medium text-gray-900 hover:text-[var(--signal)]">
                                        {{ $customer->name }}
                                    </a>
                                </td>
                                <td class="p-3 hidden sm:table-cell text-gray-500">{{ $customer->phone ?? '-' }}</td>
                                <td class="p-3"><x-badge :status="$customer->status" /></td>
                                <td class="p-3 text-right">
                                    <form action="{{ route('customers.activate', $customer) }}" method="POST" class="inline-flex items-center gap-2 justify-end" onsubmit="return confirm('Aktifkan pelanggan ini?')">
                                        @csrf
                                        <div class="flex flex-col text-left">
                                            <label class="text-[9px] uppercase font-mono-tech text-gray-400">Tgl Aktivasi</label>
                                            <input type="date" name="activation_date" value="{{ date('Y-m-d') }}" class="border-2 border-[var(--ink)] text-xs px-2 py-1 focus:outline-none focus:border-[var(--signal)]">
                                        </div>
                                        <button type="submit" class="self-end px-3 py-1.5 border-2 border-[var(--ink)] bg-[var(--good)] text-white text-xs font-semibold hard-shadow-sm hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-0 active:translate-y-0 active:shadow-none transition">
                                            Aktifkan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-gray-400">Tidak ada customer yang memerlukan aktivasi (semua aktif).</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $customers->links() }}
    </div>
</x-app-layout>
