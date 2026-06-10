@extends('layouts.app')

@section('title', $communication->subject)

@section('content')
@php
    $clients = \App\Models\Client::orderBy('first_name')->get();
@endphp
<div class="mx-auto max-w-3xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <div class="mb-1 flex items-center gap-2">
                <span class="badge {{ $communication->isSent() ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700' }}">
                    {{ __($communication->direction->label()) }}
                </span>
                @if ($communication->isReceived() && ! $communication->read)
                    <span class="badge bg-amber-100 text-amber-700">{{ __('Unread') }}</span>
                @endif
            </div>
            <h1 class="text-2xl font-bold">{{ $communication->subject }}</h1>
        </div>
        @can('create', App\Models\Communication::class)
            <button type="button" @click="$dispatch('open-compose-email-modal', { client_id: '{{ $communication->client_id }}' })" class="btn btn-primary">
                {{ __('Reply') }}
            </button>
        @endcan
    </div>

    <div class="card p-6 space-y-4">
        <div class="grid gap-3 text-sm md:grid-cols-2">
            <div><span class="text-muted-foreground">{{ __('Client') }}:</span> <a href="{{ route('clients.show', $communication->client) }}" class="font-medium hover:underline">{{ $communication->client->fullName() }}</a></div>
            <div><span class="text-muted-foreground">{{ __('Date') }}:</span> {{ $communication->created_at->format('M d, Y H:i') }}</div>
            <div><span class="text-muted-foreground">{{ __('From') }}:</span> {{ $communication->from_email }}</div>
            <div><span class="text-muted-foreground">{{ __('To') }}:</span> {{ $communication->to_email }}</div>
        </div>
        <hr class="border-border">
        <div class="whitespace-pre-wrap text-sm leading-relaxed">{{ $communication->body }}</div>
    </div>

    <div class="flex gap-3">
        <a href="{{ route('communications.index', ['client_id' => $communication->client_id]) }}" class="btn btn-secondary">{{ __('Email History') }}</a>
        <a href="{{ route('communications.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
    </div>
</div>

<!-- Compose Email Modal -->
<div
    x-data="{ open: @json($errors->any()), fields: { client_id: @js(old('client_id', $communication->client_id)), subject: @js(old('subject', 'Re: ' . $communication->subject)), body: @js(old('body', '')) } }"
    x-show="open"
    x-cloak
    @open-compose-email-modal.window="open = true; fields.client_id = $event.detail.client_id || ''"
    class="fixed inset-0 z-[200] flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
>
    <div class="absolute inset-0 bg-foreground/20 backdrop-blur-sm" @click="open = false"></div>
    <div class="relative z-10 w-full max-w-lg overflow-hidden rounded-lg border border-border bg-card shadow-lg" @click.stop>
        <div class="flex items-center justify-between border-b border-border px-4 py-3">
            <h2 class="text-sm font-semibold text-foreground">{{ __('Compose Email') }}</h2>
            <button type="button" @click="open = false" class="rounded-md p-1 text-muted-foreground hover:bg-muted" aria-label="{{ __('Close') }}">
                @include('partials.icon', ['name' => 'x', 'class' => 'h-4 w-4'])
            </button>
        </div>
        <form method="POST" action="{{ route('communications.store') }}" class="p-4 space-y-4">
            @csrf
            <div>
                <label class="mb-1 block text-sm font-medium">{{ __('Client') }}</label>
                <select name="client_id" x-model="fields.client_id" required class="input">
                    <option value="">— {{ __('Select client') }} —</option>
                    @foreach ($clients as $c)
                        <option value="{{ $c->id }}">{{ $c->fullName() }} ({{ $c->email ?: __('no email') }})</option>
                    @endforeach
                </select>
                @error('client_id') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">{{ __('Subject') }}</label>
                <input type="text" name="subject" x-model="fields.subject" required class="input">
                @error('subject') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">{{ __('Message') }}</label>
                <textarea name="body" rows="8" x-model="fields.body" required class="input"></textarea>
                @error('body') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>
            <div class="flex justify-end gap-2 border-t border-border pt-3">
                <button type="button" @click="open = false" class="btn btn-secondary">{{ __('Cancel') }}</button>
                <button type="submit" class="btn btn-primary">
                    @include('partials.icon', ['name' => 'mail', 'class' => 'h-3.5 w-3.5'])
                    {{ __('Send Email') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
