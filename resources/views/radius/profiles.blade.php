<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">Radius Profiles</h2>
    </x-slot>

    <div class="space-y-6">
        <div class="bg-white border-2 border-[var(--ink)] overflow-hidden">
            <div class="px-4 py-3 border-b-2 border-[var(--ink)] font-mono-tech text-[11px] uppercase tracking-wide text-gray-500">
                Speed Profiles & Group Attributes (FreeRADIUS)
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-[var(--paper)] text-gray-500 font-mono-tech text-[10px] uppercase tracking-wide border-b border-[var(--ink)]">
                        <tr>
                            <th class="p-3 text-left">Nama Profile</th>
                            <th class="p-3 text-left">Paket Relasi</th>
                            <th class="p-3 text-left">Group Checks (radgroupcheck)</th>
                            <th class="p-3 text-left">Group Replies (radgroupreply)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-mono-tech text-xs">
                        @forelse ($packages as $package)
                            <tr class="hover:bg-[var(--paper)]">
                                <td class="p-3 font-bold text-gray-900 whitespace-nowrap">
                                    <span class="px-2 py-1 border-2 border-[var(--ink)] bg-gray-100">{{ $package->radius_profile }}</span>
                                </td>
                                <td class="p-3 font-sans text-sm text-gray-700 whitespace-nowrap">
                                    {{ $package->package_name }}
                                </td>
                                <td class="p-3 text-gray-600">
                                    @php
                                        $checks = $groupChecks->get($package->radius_profile) ?? collect();
                                    @endphp
                                    @forelse ($checks as $check)
                                        <div class="font-mono text-xs bg-gray-50 p-1 border border-gray-100 mb-1 inline-block mr-1">
                                            {{ $check->attribute }} {{ $check->op }} <span class="font-bold text-gray-900">{{ $check->value }}</span>
                                        </div>
                                    @empty
                                        <span class="text-gray-400 font-sans italic">Tidak ada parameter check</span>
                                    @endforelse
                                </td>
                                <td class="p-3 text-gray-600">
                                    @php
                                        $replies = $groupReplies->get($package->radius_profile) ?? collect();
                                    @endphp
                                    @forelse ($replies as $reply)
                                        <div class="font-mono text-xs bg-gray-50 p-1 border border-gray-100 mb-1 inline-block mr-1">
                                            {{ $reply->attribute }} {{ $reply->op }} <span class="font-bold text-[var(--signal)]">{{ $reply->value }}</span>
                                        </div>
                                    @empty
                                        <span class="text-gray-400 font-sans italic">Tidak ada parameter reply</span>
                                    @endforelse
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-6 text-center text-gray-400 font-sans">Belum ada profile terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
