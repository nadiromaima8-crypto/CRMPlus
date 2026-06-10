@props([
    'viewUrl' => null,
    'editUrl' => null,
    'deleteUrl' => null,
    'viewLabel' => 'View Details',
    'deleteTitle' => 'Delete Item',
    'deleteMessage' => 'Are you sure you want to delete this item? This action cannot be undone.',
    'editFields' => null,
    'viewFields' => null,
    'resourceId' => null,
])

<div x-data="{ menuOpen: false }" class="relative inline-flex justify-end">
    <button
        type="button"
        @click.stop="menuOpen = !menuOpen"
        class="inline-flex h-8 w-8 items-center justify-center rounded-md text-muted-foreground hover:bg-muted hover:text-foreground"
        aria-label="{{ __('Actions') }}"
    >
        @include('partials.icon', ['name' => 'more-vertical', 'class' => 'h-4 w-4'])
    </button>

    <div
        x-show="menuOpen"
        x-cloak
        @click.outside="menuOpen = false"
        @keydown.escape.window="menuOpen = false"
        class="absolute right-0 top-full z-[100] mt-1 min-w-[10.5rem] rounded-md border border-border bg-card py-1 shadow-md"
    >
        @if ($viewUrl)
            @if ($viewFields)
                <button
                    type="button"
                    class="dropdown-item w-full text-left"
                    @click="menuOpen = false; $dispatch('open-view-modal', { fields: @js($viewFields), id: '{{ $resourceId ?? '' }}' })"
                >
                    @include('partials.icon', ['name' => 'eye', 'class' => 'h-4 w-4'])
                    {{ __($viewLabel) }}
                </button>
            @else
                <a href="{{ $viewUrl }}" class="dropdown-item" @click="menuOpen = false">
                    @include('partials.icon', ['name' => 'eye', 'class' => 'h-4 w-4'])
                    {{ __($viewLabel) }}
                </a>
            @endif
        @endif

        @if ($editUrl)
            @if ($editFields)
                <button
                    type="button"
                    class="dropdown-item w-full text-left"
                    @click="menuOpen = false; $dispatch('open-edit-modal', { action: '{{ $editUrl }}', fields: @js($editFields), id: '{{ $resourceId ?? '' }}' })"
                >
                    @include('partials.icon', ['name' => 'pencil', 'class' => 'h-4 w-4'])
                    {{ __('Edit') }}
                </button>
            @else
                <a href="{{ $editUrl }}" class="dropdown-item" @click="menuOpen = false">
                    @include('partials.icon', ['name' => 'pencil', 'class' => 'h-4 w-4'])
                    {{ __('Edit') }}
                </a>
            @endif
        @endif

        @if ($deleteUrl)
            <button
                type="button"
                class="dropdown-item dropdown-item-danger w-full text-left"
                @click="menuOpen = false; $store.deleteModal.openModal(@js(__($deleteTitle)), @js(__($deleteMessage)), @js($deleteUrl))"
            >
                @include('partials.icon', ['name' => 'trash', 'class' => 'h-4 w-4'])
                {{ __('Delete') }}
            </button>
        @endif
    </div>
</div>
