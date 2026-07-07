<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="font-bold text-lg">ISP Retail Billing</a>
                </div>

                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex items-center">
                    <a href="{{ route('dashboard') }}" class="text-sm text-gray-700 hover:text-gray-900">Dashboard</a>

                    @can('customers.view')
                        <a href="{{ route('customers.index') }}" class="text-sm text-gray-700 hover:text-gray-900">Pelanggan</a>
                    @endcan

                    @can('packages.view')
                        <a href="{{ route('packages.index') }}" class="text-sm text-gray-700 hover:text-gray-900">Paket</a>
                    @endcan

                    @can('invoices.view')
                        <a href="{{ route('invoices.index') }}" class="text-sm text-gray-700 hover:text-gray-900">Invoice</a>
                    @endcan

                    @can('payments.view')
                        <a href="{{ route('payments.index') }}" class="text-sm text-gray-700 hover:text-gray-900">Pembayaran</a>
                    @endcan

                    @can('tickets.view')
                        <a href="{{ route('tickets.index') }}" class="text-sm text-gray-700 hover:text-gray-900">Tiket</a>
                    @endcan

                    @can('network.view')
                        <a href="{{ route('network.index') }}" class="text-sm text-gray-700 hover:text-gray-900">Network</a>
                    @endcan

                    @role('super_admin')
                        <a href="{{ route('users.index') }}" class="text-sm text-gray-700 hover:text-gray-900">User Management</a>
                    @endrole

                    @role('customer')
                        <a href="{{ route('portal.dashboard') }}" class="text-sm text-gray-700 hover:text-gray-900">Portal Saya</a>
                        <a href="{{ route('portal.invoices') }}" class="text-sm text-gray-700 hover:text-gray-900">Tagihan Saya</a>
                        <a href="{{ route('portal.tickets') }}" class="text-sm text-gray-700 hover:text-gray-900">Tiket Saya</a>
                    @endrole
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <span class="text-sm text-gray-500 me-4">{{ Auth::user()->name }} ({{ Auth::user()->roles->pluck('name')->join(', ') }})</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-gray-700 hover:text-gray-900">Logout</button>
                </form>
            </div>
        </div>
    </div>
</nav>
