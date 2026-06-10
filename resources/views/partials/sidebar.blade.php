@php
    $menuItems = [
        ['name' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'layout-dashboard', 'roles' => ['admin', 'user']],
        ['name' => 'Clients', 'route' => 'clients.index', 'icon' => 'users', 'roles' => ['admin', 'user']],
        ['name' => 'Leads', 'route' => 'leads.index', 'icon' => 'user-plus', 'roles' => ['admin', 'user']],
        ['name' => 'Deals', 'route' => 'deals.index', 'icon' => 'briefcase', 'roles' => ['admin', 'user']],
        ['name' => 'Tasks', 'route' => 'tasks.index', 'icon' => 'check-square', 'roles' => ['admin', 'user']],
        ['name' => 'Calendar', 'route' => 'calendar.index', 'icon' => 'calendar', 'roles' => ['admin', 'user']],
        ['name' => 'Reports', 'route' => 'reports.index', 'icon' => 'bar-chart-3', 'roles' => ['admin', 'user']],
        ['name' => 'Notes', 'route' => 'notes.index', 'icon' => 'file-text', 'roles' => ['admin', 'user']],
        ['name' => 'Communications', 'route' => 'communications.index', 'icon' => 'mail', 'roles' => ['admin', 'user']],
        ['name' => 'Notifications', 'route' => 'notifications.index', 'icon' => 'bell', 'roles' => ['admin', 'user']],
        ['name' => 'Users', 'route' => 'users.index', 'icon' => 'shield', 'roles' => ['admin']],
        ['name' => 'Settings', 'route' => 'settings.index', 'icon' => 'settings', 'roles' => ['admin', 'user']],
    ];

    $userRole = auth()->user()->role->value;
    $visibleItems = array_filter($menuItems, fn ($item) => in_array($userRole, $item['roles'], true));
@endphp

<aside class="layout-sidebar fixed left-0 top-0 z-40 h-screen bg-sidebar text-sidebar-foreground">
    <div class="flex h-full flex-col">
        <div class="flex h-[var(--header-height)] items-center gap-2.5 border-b border-sidebar-border px-4">
            <div class="flex h-8 w-8 items-center justify-center rounded-md bg-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-primary-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
            </div>
            <span class="text-lg font-bold">CRMPlus</span>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-3">
            <ul class="flex flex-col gap-0.5">
                @foreach ($visibleItems as $item)
                    @php $active = request()->routeIs(str_replace('.index', '.*', $item['route'])) || request()->routeIs($item['route']); @endphp
                    <li>
                        <a href="{{ route($item['route']) }}"
                           class="flex items-center gap-2.5 rounded-md px-2.5 py-2 text-xs font-medium transition-colors {{ $active ? 'bg-sidebar-accent text-sidebar-accent-foreground' : 'text-sidebar-foreground/70 hover:bg-sidebar-accent/50 hover:text-sidebar-foreground' }}">
                            @include('partials.icon', ['name' => $item['icon'], 'class' => 'h-4 w-4'])
                            {{ __($item['name']) }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="border-t border-sidebar-border p-3">
            <p class="text-center text-[10px] text-sidebar-foreground/50">{{ __(auth()->user()->role->label()) }}</p>
        </div>
    </div>
</aside>
