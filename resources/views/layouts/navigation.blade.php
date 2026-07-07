<nav x-data="{ open: false }" class="bg-white border-r border-primary-100 w-64 flex-shrink-0 hidden md:flex flex-col">
    <div class="px-4 py-6">
        <a href="{{ route('dashboard') }}" class="font-bold text-lg text-primary-700">ISP Retail Billing</a>
    </div>

    <div class="flex-1 overflow-y-auto px-2">
        <div class="space-y-1">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-md text-base font-medium text-primary-800 hover:bg-primary-50">Dashboard</a>

            @can('customers.view')
                <a href="{{ route('customers.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-primary-800 hover:bg-primary-50">Pelanggan</a>
            @endcan

            @can('packages.view')
                <a href="{{ route('packages.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-primary-800 hover:bg-primary-50">Paket</a>
            @endcan

            @can('invoices.view')
                <a href="{{ route('invoices.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-primary-800 hover:bg-primary-50">Invoice</a>
            @endcan

            @can('payments.view')
                <a href="{{ route('payments.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-primary-800 hover:bg-primary-50">Pembayaran</a>
            @endcan

            @can('tickets.view')
                <a href="{{ route('tickets.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-primary-800 hover:bg-primary-50">Tiket</a>
            @endcan

            @can('network.view')
                <a href="{{ route('network.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-primary-800 hover:bg-primary-50">Network</a>
            @endcan

            @role('super_admin')
                <a href="{{ route('users.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-primary-800 hover:bg-primary-50">User Management</a>
            @endrole

            @role('customer')
                <a href="{{ route('portal.dashboard') }}" class="block px-3 py-2 rounded-md text-base font-medium text-primary-800 hover:bg-primary-50">Portal Saya</a>
                <a href="{{ route('portal.invoices') }}" class="block px-3 py-2 rounded-md text-base font-medium text-primary-800 hover:bg-primary-50">Tagihan Saya</a>
                <a href="{{ route('portal.tickets') }}" class="block px-3 py-2 rounded-md text-base font-medium text-primary-800 hover:bg-primary-50">Tiket Saya</a>
            @endrole
        </div>
    </div>

    <div class="px-4 py-4 border-t border-primary-100">
        <div class="text-sm text-primary-700 mb-2">{{ Auth::user()->name }} ({{ Auth::user()->roles->pluck('name')->join(', ') }})</div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-left px-3 py-2 rounded-md text-sm font-medium text-primary-800 hover:bg-primary-50">Logout</button>
        </form>
    </div>
</nav>

<!-- Mobile topbar with collapsible menu -->
<div x-data="{ open: false }" class="md:hidden bg-white border-b border-primary-100">
    <div class="px-4 py-3 flex items-center justify-between">
        <a href="{{ route('dashboard') }}" class="font-bold text-lg text-primary-700">ISP Retail Billing</a>
        <button @click="open = !open" class="px-3 py-2 rounded-md text-primary-800">Menu</button>
    </div>

    <div x-show="open" x-cloak class="px-4 pb-4">
        <div class="space-y-1">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-md text-base font-medium text-primary-800 hover:bg-primary-50">Dashboard</a>

            @can('customers.view')
                <a href="{{ route('customers.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-primary-800 hover:bg-primary-50">Pelanggan</a>
            @endcan

            @can('packages.view')
                <a href="{{ route('packages.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-primary-800 hover:bg-primary-50">Paket</a>
            @endcan

            @can('invoices.view')
                <a href="{{ route('invoices.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-primary-800 hover:bg-primary-50">Invoice</a>
            @endcan

            @can('payments.view')
                <a href="{{ route('payments.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-primary-800 hover:bg-primary-50">Pembayaran</a>
            @endcan

            @can('tickets.view')
                <a href="{{ route('tickets.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-primary-800 hover:bg-primary-50">Tiket</a>
            @endcan

            @can('network.view')
                <a href="{{ route('network.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-primary-800 hover:bg-primary-50">Network</a>
            @endcan

            @role('super_admin')
                <a href="{{ route('users.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-primary-800 hover:bg-primary-50">User Management</a>
            @endrole

            @role('customer')
                <a href="{{ route('portal.dashboard') }}" class="block px-3 py-2 rounded-md text-base font-medium text-primary-800 hover:bg-primary-50">Portal Saya</a>
                <a href="{{ route('portal.invoices') }}" class="block px-3 py-2 rounded-md text-base font-medium text-primary-800 hover:bg-primary-50">Tagihan Saya</a>
                <a href="{{ route('portal.tickets') }}" class="block px-3 py-2 rounded-md text-base font-medium text-primary-800 hover:bg-primary-50">Tiket Saya</a>
            @endrole

            <div class="pt-3 border-t border-primary-100">
                <div class="text-sm text-primary-700 mb-2">{{ Auth::user()->name }} ({{ Auth::user()->roles->pluck('name')->join(', ') }})</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-md text-sm font-medium text-primary-800 hover:bg-primary-50">Logout</button>
                </form>
            </div>
        </div>
    </div>
</div>
