<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Network Monitoring</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="mb-4 p-4 bg-primary-50 text-primary-800 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white shadow rounded overflow-x-auto">
                <div class="p-3 font-semibold bg-gray-50">Sesi Online ({{ $onlineSessions->count() }})</div>
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Username</th>
                            <th class="p-3">NAS IP</th>
                            <th class="p-3">Mulai</th>
                            <th class="p-3">Input</th>
                            <th class="p-3">Output</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($onlineSessions as $session)
                            <tr class="border-t">
                                <td class="p-3">{{ $session->username }}</td>
                                <td class="p-3">{{ $session->nasipaddress }}</td>
                                <td class="p-3">{{ $session->acctstarttime }}</td>
                                <td class="p-3">{{ number_format($session->acctinputoctets / 1048576, 2) }} MB</td>
                                <td class="p-3">{{ number_format($session->acctoutputoctets / 1048576, 2) }} MB</td>
                                <td class="p-3">
                                    <form action="{{ route('network.disconnect', $session) }}" method="POST" onsubmit="return confirm('Putus sesi pelanggan ini?')">
                                        @csrf
                                        <button type="submit" class="text-red-600">Disconnect</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="bg-white shadow rounded overflow-x-auto">
                <div class="p-3 font-semibold bg-gray-50">Riwayat Sesi</div>
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Username</th>
                            <th class="p-3">NAS IP</th>
                            <th class="p-3">Mulai</th>
                            <th class="p-3">Selesai</th>
                            <th class="p-3">Terminate Cause</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentSessions as $session)
                            <tr class="border-t">
                                <td class="p-3">{{ $session->username }}</td>
                                <td class="p-3">{{ $session->nasipaddress }}</td>
                                <td class="p-3">{{ $session->acctstarttime }}</td>
                                <td class="p-3">{{ $session->acctstoptime }}</td>
                                <td class="p-3">{{ $session->acctterminatecause }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="p-3">{{ $recentSessions->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
