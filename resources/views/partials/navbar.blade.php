@php
    $unreadCount = $unreadCount ?? 0;
@endphp

<header class="layout-header fixed right-0 top-0 z-30 border-b border-border bg-card">
    <div class="flex h-full items-center justify-between px-4">
        <form action="{{ route('clients.index') }}" method="GET" class="relative w-64 max-w-full">
            <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            <input type="search" name="search" value="{{ request('search') }}" placeholder="{{ __('Search...') }}"
                   class="input h-8 bg-muted/50 pl-8 text-xs">
        </form>

        <div class="flex items-center gap-2">
            <a href="{{ route('notifications.index') }}" class="relative rounded-md p-1.5 hover:bg-muted">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                @if ($unreadCount > 0)
                    <span class="absolute -right-0.5 -top-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-destructive text-[10px] font-medium text-destructive-foreground">{{ $unreadCount }}</span>
                @endif
            </a>

            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" type="button" class="flex items-center gap-1.5 rounded-md px-1.5 py-1 hover:bg-muted">
                    @if (auth()->user()->avatarUrl())
                        <img src="{{ auth()->user()->avatarUrl() }}" alt="" class="h-7 w-7 rounded-full object-cover" loading="lazy" decoding="async">
                    @else
                        <div class="flex h-7 w-7 items-center justify-center rounded-full bg-primary text-xs font-medium text-primary-foreground">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    @endif
                    <span class="hidden text-xs font-medium sm:inline">{{ auth()->user()->name }}</span>
                </button>
                <div x-show="open" @click.outside="open = false" x-cloak class="absolute right-0 mt-1 w-40 rounded-md border border-border bg-card py-1 shadow-md">
                    <a href="{{ route('settings.index') }}" class="dropdown-item text-xs">{{ __('Profile') }}</a>
                    <a href="{{ route('settings.index') }}" class="dropdown-item text-xs">{{ __('Settings') }}</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item dropdown-item-danger text-xs">{{ __('Logout') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
