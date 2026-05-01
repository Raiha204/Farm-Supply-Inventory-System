@php
    $user = Auth::user();
    $homeRoute = $user && $user->isAdmin() ? route('admin.dashboard') : route('staff.dashboard');

    $links = $user && $user->isAdmin()
        ? [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'icon' => 'dashboard'],
            ['label' => 'Users', 'route' => 'admin.users.index', 'match' => 'admin.users.*', 'icon' => 'users'],
            ['label' => 'Suppliers', 'route' => 'admin.suppliers.index', 'match' => 'admin.suppliers.*', 'icon' => 'supplier'],
            ['label' => 'Reports', 'route' => 'admin.reports.index', 'match' => 'admin.reports.*', 'icon' => 'reports'],
        ]
        : [
            ['label' => 'Dashboard', 'route' => 'staff.dashboard', 'match' => 'staff.dashboard', 'icon' => 'dashboard'],
            ['label' => 'Products', 'route' => 'staff.products.index', 'match' => 'staff.products.*', 'icon' => 'products'],
            ['label' => 'Inventory', 'route' => 'staff.inventory.index', 'match' => 'staff.inventory.*', 'icon' => 'inventory'],
            ['label' => 'Sales', 'route' => 'staff.sales.index', 'match' => 'staff.sales.*', 'icon' => 'sales'],
        ];
@endphp

<div x-cloak x-show="sidebarOpen" x-transition.opacity class="farm-sidebar-backdrop lg:hidden" @click="sidebarOpen = false"></div>

<div class="farm-mobile-bar lg:hidden">
    <a href="{{ $homeRoute }}" class="farm-brand farm-brand-mobile">
        <span class="farm-brand-mark">FS</span>
        <span class="farm-brand-copy">
            <span class="farm-brand-title">Farm Supply</span>
        </span>
    </a>
    <button type="button" class="farm-icon-button" @click="sidebarOpen = ! sidebarOpen" aria-label="Open navigation">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
        </svg>
    </button>
</div>

<aside class="farm-sidebar" :class="{ 'is-open': sidebarOpen }">
    <div class="farm-sidebar-inner">
        <a href="{{ $homeRoute }}" class="farm-brand">
            <span class="farm-brand-mark">FS</span>
            <span class="farm-brand-copy">
                <span class="farm-brand-title">Farm Supply</span>
                <span class="farm-brand-subtitle">Inventory System</span>
            </span>
        </a>

        <nav class="farm-sidebar-nav" aria-label="Primary navigation">
            @foreach ($links as $link)
                @php $active = request()->routeIs($link['match']); @endphp
                <a href="{{ route($link['route']) }}" class="farm-sidebar-link {{ $active ? 'is-active' : '' }}">
                    <span class="farm-sidebar-icon">
                        @switch($link['icon'])
                            @case('users')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16 19v-1.5A3.5 3.5 0 0 0 12.5 14h-5A3.5 3.5 0 0 0 4 17.5V19" /><path stroke-linecap="round" stroke-linejoin="round" d="M10 10a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M20 19v-1a3 3 0 0 0-2-2.83M16 4.18a3 3 0 0 1 0 5.64" /></svg>
                                @break
                            @case('supplier')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 19h16M5 19V8l7-4 7 4v11M9 19v-6h6v6M8 10h.01M16 10h.01" /></svg>
                                @break
                            @case('reports')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 19V5M19 19H5M9 16v-5M13 16V8M17 16v-7" /></svg>
                                @break
                            @case('products')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7.5 12 3 4 7.5m16 0-8 4.5m8-4.5v9L12 21m0-9L4 7.5m8 4.5v9M4 7.5v9L12 21" /></svg>
                                @break
                            @case('inventory')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 5h12l1 4H5l1-4ZM5 9v10h14V9M9 13h6" /></svg>
                                @break
                            @case('sales')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h15l-2 8H8L6 6ZM6 6 5 3H3M9 20a1 1 0 1 0 0-2 1 1 0 0 0 0 2ZM18 20a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" /></svg>
                                @break
                            @default
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 13h6V4H4v9ZM14 20h6V4h-6v16ZM4 20h6v-4H4v4Z" /></svg>
                        @endswitch
                    </span>
                    <span>{{ $link['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="farm-sidebar-user">
            <div class="farm-user-card">
                <div class="farm-user-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                <div class="min-w-0">
                    <p class="farm-user-name">{{ $user->name }}</p>
                    <p class="farm-user-role">{{ $user->role }}</p>
                </div>
            </div>

            <div class="farm-sidebar-actions">
                <a href="{{ route('profile.edit') }}" class="farm-sidebar-link farm-sidebar-link-small">
                    <span class="farm-sidebar-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM4 20a8 8 0 0 1 16 0" /></svg>
                    </span>
                    <span>Profile</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="farm-sidebar-link farm-sidebar-link-small w-full">
                        <span class="farm-sidebar-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 17 15 12l-5-5M15 12H3M21 4v16" /></svg>
                        </span>
                        <span>Log Out</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>
