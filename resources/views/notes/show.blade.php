@extends('layouts.app')

@section('title', $note->title)

@section('content')
@php
    $clients = \App\Models\Client::orderBy('first_name')->get();
    $deals = \App\Models\Deal::orderBy('name')->get();
@endphp
<div class="mx-auto max-w-2xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold">{{ $note->title }}</h1>
            <p class="text-muted-foreground">{{ __($note->contextLabel()) }}</p>
        </div>
        @can('update', $note)
            <button type="button" @click="$dispatch('open-edit-modal', { action: '{{ route('notes.update', $note) }}', fields: { title: @js($note->title), content: @js($note->content), client_id: @js($note->client_id ?? ''), deal_id: @js($note->deal_id ?? '') }, id: '{{ $note->id }}' })" class="btn btn-primary">
                {{ __('Edit') }}
            </button>
        @endcan
    </div>

    <div class="card p-6 space-y-4">
        <div class="flex flex-wrap gap-4 text-sm text-muted-foreground">
            <span>{{ __('Author') }}: {{ $note->author->name }}</span>
            <span>{{ __('Joined') }}: {{ $note->created_at->format('M d, Y H:i') }}</span>
            @if ($note->updated_at->ne($note->created_at))
                <span>{{ __('Update') }}: {{ $note->updated_at->format('M d, Y H:i') }}</span>
            @endif
        </div>
        <div class="prose max-w-none">
            <p class="whitespace-pre-wrap">{{ $note->content }}</p>
        </div>
        <a href="{{ route('notes.index') }}" class="btn btn-secondary">{{ __('Back to list') }}</a>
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
@endsection
