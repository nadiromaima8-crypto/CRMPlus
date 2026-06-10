@extends('layouts.app')

@section('title', __('Notes'))

@section('content')
<div class="space-y-4" x-data="{}">
    <div class="page-header flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1>{{ __('Notes') }}</h1>
            <p>{{ __('Write down important notes') }}</p>
        </div>
        @can('create', App\Models\Note::class)
            <button type="button" @click="$dispatch('open-create-modal')" class="btn btn-primary">
                @include('partials.icon', ['name' => 'plus', 'class' => 'h-3.5 w-3.5'])
                {{ __('Add Note') }}
            </button>
        @endcan
    </div>

    <div class="card p-4">
        <form method="GET" action="{{ route('notes.index') }}" class="grid gap-3 md:grid-cols-4">
            <div class="md:col-span-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="{{ __('Search notes...') }}" class="input">
            </div>
            <div>
                <select name="client_id" class="input">
                    <option value="">{{ __('All clients') }}</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" @selected($clientId == $client->id)>{{ $client->fullName() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <select name="deal_id" class="input">
                    <option value="">{{ __('All deals') }}</option>
                    @foreach ($deals as $deal)
                        <option value="{{ $deal->id }}" @selected($dealId == $deal->id)>{{ $deal->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-secondary">{{ __('Filter') }}</button>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="border-b border-border bg-muted/50">
                    <tr>
                        <th class="table-th">{{ __('Title') }}</th>
                        <th class="table-th">{{ __('Context') }}</th>
                        <th class="table-th">{{ __('Author') }}</th>
                        <th class="table-th">{{ __('Date') }}</th>
                        <th class="table-th text-right">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse ($notes as $note)
                        <tr class="transition-colors hover:bg-muted/30">
                            <td class="table-td font-medium">{{ $note->title }}</td>
                            <td class="table-td text-muted-foreground">{{ __($note->contextLabel()) }}</td>
                            <td class="table-td text-muted-foreground">{{ $note->author->name }}</td>
                            <td class="table-td text-muted-foreground">{{ $note->created_at->format('M d, Y') }}</td>
                            <td class="table-td">
                                @include('partials.row-actions', [
                                    'viewUrl' => route('notes.show', $note),
                                    'editUrl' => auth()->user()->can('update', $note) ? route('notes.update', $note) : null,
                                    'deleteUrl' => auth()->user()->can('delete', $note) ? route('notes.destroy', $note) : null,
                                    'deleteTitle' => 'Delete Note',
                                    'deleteMessage' => 'Are you sure you want to delete this note?',
                                    'editFields' => [
                                        'title' => $note->title,
                                        'content' => $note->content,
                                        'client_id' => $note->client_id ?? '',
                                        'deal_id' => $note->deal_id ?? '',
                                    ],
                                    'viewFields' => [
                                        'title' => $note->title,
                                        'content' => $note->content,
                                        'client_id' => $note->client_id ?? '',
                                        'deal_id' => $note->deal_id ?? '',
                                        'context_label' => __($note->contextLabel()),
                                        'author_name' => $note->author->name,
                                        'created_at' => $note->created_at->format('M d, Y H:i'),
                                        'edit_url' => auth()->user()->can('update', $note) ? route('notes.update', $note) : null,
                                    ],
                                    'resourceId' => $note->id,
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-sm text-muted-foreground">{{ __('No notes found') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($notes->hasPages())
            <div class="border-t border-border px-4 py-3">{{ $notes->links() }}</div>
        @endif
    </div>
</div>

<!-- Create Note Modal -->
<div
    x-data="{ open: @json($errors->any() && old('_method') === null) }"
    x-show="open"
    x-cloak
    @open-create-modal.window="open = true"
    class="fixed inset-0 z-[200] flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
>
    <div class="absolute inset-0 bg-foreground/20 backdrop-blur-sm" @click="open = false"></div>
    <div class="relative z-10 w-full max-w-lg overflow-hidden rounded-lg border border-border bg-card shadow-lg" @click.stop>
        <div class="flex items-center justify-between border-b border-border px-4 py-3">
            <h2 class="text-sm font-semibold text-foreground">{{ __('Add Note') }}</h2>
            <button type="button" @click="open = false" class="rounded-md p-1 text-muted-foreground hover:bg-muted" aria-label="{{ __('Close') }}">
                @include('partials.icon', ['name' => 'x', 'class' => 'h-4 w-4'])
            </button>
        </div>
        <form method="POST" action="{{ route('notes.store') }}" class="p-4 space-y-4">
            @csrf
            <div>
                <label class="mb-1 block text-sm font-medium">{{ __('Title') }}</label>
                <input type="text" name="title" value="{{ old('title') }}" required class="input">
                @error('title') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">{{ __('Content') }}</label>
                <textarea name="content" rows="5" required class="input">{{ old('content') }}</textarea>
                @error('content') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Client (optional)') }}</label>
                    <select name="client_id" class="input">
                        <option value="">— {{ __('None') }} —</option>
                        @foreach ($clients as $client)
                            <option value="{{ $client->id }}" @selected(old('client_id') == $client->id)>{{ $client->fullName() }}</option>
                        @endforeach
                    </select>
                    @error('client_id') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Deal / Project (optional)') }}</label>
                    <select name="deal_id" class="input">
                        <option value="">— {{ __('None') }} —</option>
                        @foreach ($deals as $deal)
                            <option value="{{ $deal->id }}" @selected(old('deal_id') == $deal->id)>{{ $deal->name }}</option>
                        @endforeach
                    </select>
                    @error('deal_id') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="flex justify-end gap-2 border-t border-border pt-3">
                <button type="button" @click="open = false" class="btn btn-secondary">{{ __('Cancel') }}</button>
                <button type="submit" class="btn btn-primary">{{ __('Create') }}</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Note Modal -->
<div
    x-data="{
        open: @json($errors->any() && old('_method') === 'PUT'),
        action: '{{ old('_method') === 'PUT' ? route('notes.update', old('id', 0)) : '' }}',
        fields: {
            title: @js(old('title', '')),
            content: @js(old('content', '')),
            client_id: @js(old('client_id', '')),
            deal_id: @js(old('deal_id', ''))
        },
        id: '{{ old('id', '') }}'
    }"
    x-show="open"
    x-cloak
    @open-edit-modal.window="open = true; action = $event.detail.action; fields = Object.assign({}, $event.detail.fields); id = $event.detail.id"
    class="fixed inset-0 z-[200] flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
>
    <div class="absolute inset-0 bg-foreground/20 backdrop-blur-sm" @click="open = false"></div>
    <div class="relative z-10 w-full max-w-lg overflow-hidden rounded-lg border border-border bg-card shadow-lg" @click.stop>
        <div class="flex items-center justify-between border-b border-border px-4 py-3">
            <h2 class="text-sm font-semibold text-foreground">{{ __('Edit Note') }}</h2>
            <button type="button" @click="open = false" class="rounded-md p-1 text-muted-foreground hover:bg-muted" aria-label="{{ __('Close') }}">
                @include('partials.icon', ['name' => 'x', 'class' => 'h-4 w-4'])
            </button>
        </div>
        <form method="POST" x-bind:action="action" class="p-4 space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" x-bind:value="id">
            <div>
                <label class="mb-1 block text-sm font-medium">{{ __('Title') }}</label>
                <input type="text" name="title" x-model="fields.title" required class="input">
                @error('title') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">{{ __('Content') }}</label>
                <textarea name="content" rows="5" x-model="fields.content" required class="input"></textarea>
                @error('content') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Client (optional)') }}</label>
                    <select name="client_id" x-model="fields.client_id" class="input">
                        <option value="">— {{ __('None') }} —</option>
                        @foreach ($clients as $client)
                            <option value="{{ $client->id }}">{{ $client->fullName() }}</option>
                        @endforeach
                    </select>
                    @error('client_id') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Deal / Project (optional)') }}</label>
                    <select name="deal_id" x-model="fields.deal_id" class="input">
                        <option value="">— {{ __('None') }} —</option>
                        @foreach ($deals as $deal)
                            <option value="{{ $deal->id }}">{{ $deal->name }}</option>
                        @endforeach
                    </select>
                    @error('deal_id') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="flex justify-end gap-2 border-t border-border pt-3">
                <button type="button" @click="open = false" class="btn btn-secondary">{{ __('Cancel') }}</button>
                <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
            </div>
        </form>
    </div>
</div>

<!-- View Note Modal -->
<div
    x-data="{
        open: false,
        fields: {
            title: '',
            content: '',
            client_id: '',
            deal_id: '',
            context_label: '',
            author_name: '',
            created_at: '',
            edit_url: null
        },
        id: ''
    }"
    x-show="open"
    x-cloak
    @open-view-modal.window="open = true; fields = Object.assign({}, $event.detail.fields); id = $event.detail.id"
    class="fixed inset-0 z-[200] flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
>
    <div class="absolute inset-0 bg-foreground/20 backdrop-blur-sm" @click="open = false"></div>
    <div class="relative z-10 w-full max-w-lg overflow-hidden rounded-lg border border-border bg-card shadow-lg" @click.stop>
        <div class="flex items-center justify-between border-b border-border px-4 py-3 bg-card">
            <div>
                <h2 class="text-sm font-semibold text-foreground" x-text="fields.title"></h2>
                <p class="text-xs text-muted-foreground" x-text="fields.context_label"></p>
            </div>
            <div class="flex items-center gap-2">
                <template x-if="fields.edit_url">
                    <button type="button" @click="open = false; $dispatch('open-edit-modal', { action: fields.edit_url, fields: { title: fields.title, content: fields.content, client_id: fields.client_id, deal_id: fields.deal_id }, id: id })" class="btn btn-primary btn-xs py-1 px-2 text-xs">
                        {{ __('Edit') }}
                    </button>
                </template>
                <button type="button" @click="open = false" class="rounded-md p-1 text-muted-foreground hover:bg-muted" aria-label="{{ __('Close') }}">
                    @include('partials.icon', ['name' => 'x', 'class' => 'h-4 w-4'])
                </button>
            </div>
        </div>
        
        <div class="p-6 space-y-4 text-sm">
            <div class="flex flex-wrap gap-4 text-xs text-muted-foreground border-b border-border pb-2">
                <span>{{ __('Author') }}: <span class="font-medium text-foreground" x-text="fields.author_name"></span></span>
                <span>{{ __('Date') }}: <span class="font-medium text-foreground" x-text="fields.created_at"></span></span>
            </div>
            <div class="prose max-w-none text-foreground py-2 max-h-[40vh] overflow-y-auto whitespace-pre-wrap leading-relaxed" x-text="fields.content"></div>
        </div>
        
        <div class="flex justify-end gap-2 border-t border-border p-4 bg-muted/10">
            <button type="button" @click="open = false" class="btn btn-secondary text-sm">{{ __('Close') }}</button>
        </div>
    </div>
</div>
@endsection
