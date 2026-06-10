<div
    x-data
    x-show="$store.deleteModal.open"
    x-cloak
    @keydown.escape.window="$store.deleteModal.close()"
    class="fixed inset-0 z-[200] flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
>
    <div class="absolute inset-0 bg-foreground/20 backdrop-blur-sm" @click="$store.deleteModal.close()"></div>

    <div class="relative z-10 w-full max-w-md overflow-hidden rounded-lg border border-border bg-card shadow-lg" @click.stop>
        <div class="flex items-center justify-between border-b border-border px-4 py-3">
            <h2 class="text-sm font-semibold text-foreground" x-text="$store.deleteModal.title"></h2>
            <button type="button" @click="$store.deleteModal.close()" class="rounded-md p-1 text-muted-foreground hover:bg-muted" aria-label="{{ __('Close') }}">
                @include('partials.icon', ['name' => 'x', 'class' => 'h-4 w-4'])
            </button>
        </div>

        <div class="p-4">
            <p class="text-sm text-muted-foreground" x-text="$store.deleteModal.message"></p>

            <div class="mt-4 flex justify-end gap-2">
                <button type="button" @click="$store.deleteModal.close()" class="btn btn-secondary">{{ __('Cancel') }}</button>
                <form method="POST" x-bind:action="$store.deleteModal.action">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-destructive">{{ __('Delete') }}</button>
                </form>
            </div>
        </div>
    </div>
</div>
