@php
    $link = fn ($active) => $active
        ? 'group flex items-center gap-2.5 pl-3 pr-2.5 py-2 border-2 border-[var(--line)] bg-[var(--signal)] text-white font-medium hard-shadow-sm'
        : 'group flex items-center gap-2.5 pl-3 pr-2.5 py-2 border-2 border-transparent text-gray-600 hover:border-[var(--line)] hover:bg-[var(--paper)] hover:text-[var(--ink)] transition-colors';

    $iconClass = fn ($active) => $active
        ? 'h-[18px] w-[18px] shrink-0 text-white'
        : 'h-[18px] w-[18px] shrink-0 text-gray-400 group-hover:text-[var(--ink)] transition-colors';
@endphp

{{-- Brand --}}
<div class="h-16 flex items-center gap-2.5 px-4 border-b-2 border-[var(--line)] shrink-0">
    <div class="w-8 h-8 shrink-0 border-2 border-[var(--line)] bg-[var(--ink)] flex items-center justify-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[var(--good)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.111 16.404a5.5 5.5 0 017.778 0M5.111 13.404a9.5 9.5 0 0113.778 0M2.5 10.5a13.5 13.5 0 0119 0M12 20h.01" />
        </svg>
    </div>
    <div class="min-w-0 leading-tight">
        <a href="{{ route('dashboard') }}" class="block font-semibold text-[15px] text-[var(--ink)] truncate">
            ISP Billing
        </a>
        <span class="font-mono-tech text-[10px] uppercase tracking-wider text-gray-400">Retail Ops</span>
    </div>
</div>

{{-- Nav --}}
<nav class="flex-1 overflow-y-auto nav-scroll px-3 py-4 space-y-5">

    <div class="space-y-1">
        <a href="{{ route('dashboard') }}" class="{{ $link(request()->routeIs('dashboard')) }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="{{ $iconClass(request()->routeIs('dashboard')) }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75a2.25 2.25 0 012.25-2.25h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
            </svg>
            <span class="text-sm">Dashboard</span>
        </a>
    </div>

    @canany(['customers.view', 'packages.view', 'invoices.view', 'payments.view', 'tickets.view', 'network.view'])
        <div class="space-y-1">
            <p class="font-mono-tech px-3 text-[10px] uppercase tracking-wider text-gray-400 mb-1.5">Operasional</p>

            @can('customers.view')
                <div x-data="{ open: {{ request()->routeIs('customers.*') ? 'true' : 'false' }} }" class="space-y-1">
                    <button @click="open = !open" class="w-full text-left {{ request()->routeIs('customers.*') ? 'group flex items-center justify-between pl-3 pr-2.5 py-2 border-2 border-[var(--line)] bg-[var(--signal)] text-white font-medium hard-shadow-sm' : 'group flex items-center justify-between pl-3 pr-2.5 py-2 border-2 border-transparent text-gray-600 hover:border-[var(--line)] hover:bg-[var(--paper)] hover:text-[var(--ink)] transition-colors' }}">
                        <div class="flex items-center gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="{{ $iconClass(request()->routeIs('customers.*')) }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                            </svg>
                            <span class="text-sm">Pelanggan</span>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform duration-200" :class="open ? 'rotate-90' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="pl-7 space-y-1.5 pt-1 border-l-2 border-[var(--line)]/15 ml-5 mt-1">
                        <a href="{{ route('customers.index') }}" class="block text-xs py-1 {{ request()->routeIs('customers.index') ? 'text-[var(--signal)] font-semibold' : 'text-gray-500 hover:text-[var(--ink)]' }}">
                            &bull; Data Customer
                        </a>
                        <a href="{{ route('customers.activation') }}" class="block text-xs py-1 {{ request()->routeIs('customers.activation') ? 'text-[var(--signal)] font-semibold' : 'text-gray-500 hover:text-[var(--ink)]' }}">
                            &bull; Aktivasi Customer
                        </a>
                        <a href="{{ route('customers.suspend') }}" class="block text-xs py-1 {{ request()->routeIs('customers.suspend') ? 'text-[var(--signal)] font-semibold' : 'text-gray-500 hover:text-[var(--ink)]' }}">
                            &bull; Suspend Customer
                        </a>
                        <a href="{{ route('customers.terminate') }}" class="block text-xs py-1 {{ request()->routeIs('customers.terminate') ? 'text-[var(--signal)] font-semibold' : 'text-gray-500 hover:text-[var(--ink)]' }}">
                            &bull; Terminasi Customer
                        </a>
                    </div>
                </div>
            @endcan

            @can('customers.view')
                <a href="{{ route('services.index') }}" class="{{ $link(request()->routeIs('services.*')) }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="{{ $iconClass(request()->routeIs('services.*')) }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 14.25h13.5m-13.5 0a3 3 0 01-3-3V7.5a3 3 0 013-3h13.5a3 3 0 013 3v3.75a3 3 0 01-3 3zm-.75 3h15a.75.75 0 01.75.75v.75a.75.75 0 01-.75.75H4.5a.75.75 0 01-.75-.75v-.75a.75.75 0 01.75-.75z" />
                    </svg>
                    <span class="text-sm">Layanan Internet</span>
                </a>
            @endcan

            @can('packages.view')
                <a href="{{ route('packages.index') }}" class="{{ $link(request()->routeIs('packages.*')) }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="{{ $iconClass(request()->routeIs('packages.*')) }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01M5.111 13.404a9.5 9.5 0 0113.778 0M2.5 10.5a13.5 13.5 0 0119 0" />
                    </svg>
                    <span class="text-sm">Paket Internet</span>
                </a>
            @endcan

            @canany(['invoices.view', 'payments.view'])
                <div x-data="{ open: {{ request()->routeIs('invoices.*') || request()->routeIs('payments.*') ? 'true' : 'false' }} }" class="space-y-1">
                    <button @click="open = !open" class="w-full text-left {{ request()->routeIs('invoices.*') || request()->routeIs('payments.*') ? 'group flex items-center justify-between pl-3 pr-2.5 py-2 border-2 border-[var(--line)] bg-[var(--signal)] text-white font-medium hard-shadow-sm' : 'group flex items-center justify-between pl-3 pr-2.5 py-2 border-2 border-transparent text-gray-600 hover:border-[var(--line)] hover:bg-[var(--paper)] hover:text-[var(--ink)] transition-colors' }}">
                        <div class="flex items-center gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="{{ $iconClass(request()->routeIs('invoices.*') || request()->routeIs('payments.*')) }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.214-.145A3.75 3.75 0 0112.4 12c1.782 0 3.2 1.417 3.2 3.182 0 1.765-1.418 3.182-3.2 3.182a3.72 3.72 0 01-2.006-.583m-3-12.818L6.4 6c-1.782 0-3.2 1.417-3.2 3.182 0 1.765 1.418 3.182 3.2 3.182a3.72 3.72 0 002.006-.583m3-11.236A18.91 18.91 0 0012 3c1.78 0 3.44.256 5 .732M12 3v18M3 9a9 9 0 019-9m0 0a9 9 0 019 9" />
                            </svg>
                            <span class="text-sm">Billing</span>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform duration-200" :class="open ? 'rotate-90' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="pl-7 space-y-1.5 pt-1 border-l-2 border-[var(--line)]/15 ml-5 mt-1">
                        @can('invoices.view')
                            <a href="{{ route('invoices.index') }}" class="block text-xs py-1 {{ request()->routeIs('invoices.index') ? 'text-[var(--signal)] font-semibold' : 'text-gray-500 hover:text-[var(--ink)]' }}">
                                &bull; Invoice
                            </a>
                        @endcan
                        @can('payments.view')
                            <a href="{{ route('payments.index') }}" class="block text-xs py-1 {{ request()->routeIs('payments.index') ? 'text-[var(--signal)] font-semibold' : 'text-gray-500 hover:text-[var(--ink)]' }}">
                                &bull; Payment
                            </a>
                        @endcan
                        @can('invoices.view')
                            <a href="{{ route('invoices.reminder') }}" class="block text-xs py-1 {{ request()->routeIs('invoices.reminder') ? 'text-[var(--signal)] font-semibold' : 'text-gray-500 hover:text-[var(--ink)]' }}">
                                &bull; Reminder
                            </a>
                            <a href="{{ route('invoices.overdue') }}" class="block text-xs py-1 {{ request()->routeIs('invoices.overdue') ? 'text-[var(--signal)] font-semibold' : 'text-gray-500 hover:text-[var(--ink)]' }}">
                                &bull; Overdue
                            </a>
                        @endcan
                    </div>
                </div>
            @endcanany

            @can('tickets.view')
                <a href="{{ route('tickets.index') }}" class="{{ $link(request()->routeIs('tickets.*')) }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="{{ $iconClass(request()->routeIs('tickets.*')) }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                    </svg>
                    <span class="text-sm">Tiket Support</span>
                </a>
            @endcan

            @can('network.view')
                <a href="{{ route('network.index') }}" class="{{ $link(request()->routeIs('network.*')) }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="{{ $iconClass(request()->routeIs('network.*')) }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 17.25v-.228a4.5 4.5 0 00-.12-1.03l-2.268-9.64a3.375 3.375 0 00-3.285-2.602H7.923a3.375 3.375 0 00-3.285 2.602l-2.268 9.64a4.5 4.5 0 00-.12 1.03v.228m19.5 0a3 3 0 01-3 3H5.25a3 3 0 01-3-3m19.5 0a3 3 0 00-3-3H5.25a3 3 0 00-3 3m16.5 0h.008v.008h-.008v-.008zm-3 0h.008v.008h-.008v-.008z" />
                    </svg>
                    <span class="text-sm">Network</span>
                </a>
            @endcan

            @can('network.view')
                <div x-data="{ open: {{ request()->routeIs('radius.*') ? 'true' : 'false' }} }" class="space-y-1">
                    <button @click="open = !open" class="w-full text-left {{ request()->routeIs('radius.*') ? 'group flex items-center justify-between pl-3 pr-2.5 py-2 border-2 border-[var(--line)] bg-[var(--signal)] text-white font-medium hard-shadow-sm' : 'group flex items-center justify-between pl-3 pr-2.5 py-2 border-2 border-transparent text-gray-600 hover:border-[var(--line)] hover:bg-[var(--paper)] hover:text-[var(--ink)] transition-colors' }}">
                        <div class="flex items-center gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="{{ $iconClass(request()->routeIs('radius.*')) }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-.778.099-1.533.284-2.253" />
                            </svg>
                            <span class="text-sm">Radius & PPPoE</span>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform duration-200" :class="open ? 'rotate-90' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="pl-7 space-y-1.5 pt-1 border-l-2 border-[var(--line)]/15 ml-5 mt-1">
                        <a href="{{ route('radius.accounts') }}" class="block text-xs py-1 {{ request()->routeIs('radius.accounts') ? 'text-[var(--signal)] font-semibold' : 'text-gray-500 hover:text-[var(--ink)]' }}">
                            &bull; PPPoE Accounts
                        </a>
                        <a href="{{ route('radius.sessions') }}" class="block text-xs py-1 {{ request()->routeIs('radius.sessions') ? 'text-[var(--signal)] font-semibold' : 'text-gray-500 hover:text-[var(--ink)]' }}">
                            &bull; Active Sessions
                        </a>
                        <a href="{{ route('radius.logs') }}" class="block text-xs py-1 {{ request()->routeIs('radius.logs') ? 'text-[var(--signal)] font-semibold' : 'text-gray-500 hover:text-[var(--ink)]' }}">
                            &bull; Authentication Logs
                        </a>
                        <a href="{{ route('radius.history') }}" class="block text-xs py-1 {{ request()->routeIs('radius.history') ? 'text-[var(--signal)] font-semibold' : 'text-gray-500 hover:text-[var(--ink)]' }}">
                            &bull; Usage History
                        </a>
                        <a href="{{ route('radius.profiles') }}" class="block text-xs py-1 {{ request()->routeIs('radius.profiles') ? 'text-[var(--signal)] font-semibold' : 'text-gray-500 hover:text-[var(--ink)]' }}">
                            &bull; Profiles
                        </a>
                    </div>
                </div>
            @endcan
        </div>
    @endcanany

    @role('super_admin')
        <div class="space-y-1">
            <p class="font-mono-tech px-3 text-[10px] uppercase tracking-wider text-gray-400 mb-1.5">Admin</p>
            <a href="{{ route('users.index') }}" class="{{ $link(request()->routeIs('users.*')) }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="{{ $iconClass(request()->routeIs('users.*')) }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                </svg>
                <span class="text-sm">User Management</span>
            </a>
        </div>
    @endrole

    @role('customer')
        <div class="space-y-1">
            <p class="font-mono-tech px-3 text-[10px] uppercase tracking-wider text-gray-400 mb-1.5">Portal Saya</p>

            <a href="{{ route('portal.dashboard') }}" class="{{ $link(request()->routeIs('portal.dashboard')) }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="{{ $iconClass(request()->routeIs('portal.dashboard')) }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
                <span class="text-sm">Ringkasan</span>
            </a>
            <a href="{{ route('portal.invoices') }}" class="{{ $link(request()->routeIs('portal.invoices')) }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="{{ $iconClass(request()->routeIs('portal.invoices')) }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
                <span class="text-sm">Tagihan Saya</span>
            </a>
            <a href="{{ route('portal.tickets') }}" class="{{ $link(request()->routeIs('portal.tickets')) }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="{{ $iconClass(request()->routeIs('portal.tickets')) }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                </svg>
                <span class="text-sm">Tiket Saya</span>
            </a>
        </div>
    @endrole
</nav>

{{-- Footer status --}}
<div class="shrink-0 border-t-2 border-[var(--line)] px-4 py-3">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-1.5 font-mono-tech text-[10px] uppercase tracking-wider text-gray-400">
            <span class="w-1.5 h-1.5 rounded-full bg-[var(--good)] pulse-dot"></span>
            <span>Online</span>
        </div>
        <span class="font-mono-tech text-[10px] text-gray-300">v1.0</span>
    </div>
</div>