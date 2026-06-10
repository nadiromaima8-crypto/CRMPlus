@extends('layouts.app')

@section('title', $client->fullName())

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold">{{ $client->fullName() }}</h1>
            <p class="text-muted-foreground">{{ __('Client details') }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('clients.export-pdf', $client) }}" class="btn btn-secondary">
                @include('partials.icon', ['name' => 'download', 'class' => 'h-3.5 w-3.5'])
                {{ __('Export PDF') }}
            </a>
            @can('update', $client)
                <button type="button" @click="$dispatch('open-edit-modal', { action: '{{ route('clients.update', $client) }}', fields: { first_name: @js($client->first_name), last_name: @js($client->last_name), phone: @js($client->phone ?? ''), email: @js($client->email ?? ''), address: @js($client->address ?? ''), notes: @js($client->notes ?? ''), status: @js($client->status->value) }, id: '{{ $client->id }}' })" class="btn btn-primary">
                    {{ __('Edit') }}
                </button>
            @endcan
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="card p-6 space-y-4">
            <h2 class="text-lg font-semibold">{{ __('Profile Information') }}</h2>
            <div class="grid gap-4 md:grid-cols-2">
                <div><p class="text-sm text-muted-foreground">{{ __('Phone') }}</p><p class="font-medium">{{ $client->phone ?: '—' }}</p></div>
                <div><p class="text-sm text-muted-foreground">{{ __('Email') }}</p><p class="font-medium">{{ $client->email ?: '—' }}</p></div>
                <div class="md:col-span-2"><p class="text-sm text-muted-foreground">{{ __('Address') }}</p><p class="font-medium">{{ $client->address ?: '—' }}</p></div>
                <div><p class="text-sm text-muted-foreground">{{ __('Status') }}</p><p class="font-medium">{{ __($client->status->value) }}</p></div>
                <div><p class="text-sm text-muted-foreground">{{ __('Joined') }}</p><p class="font-medium">{{ $client->created_at->format('M d, Y') }}</p></div>
                @if ($client->notes)
                    <div class="md:col-span-2"><p class="text-sm text-muted-foreground">{{ __('Remarks') }}</p><p class="font-medium">{{ $client->notes }}</p></div>
                @endif
            </div>
        </div>

        <div class="card overflow-hidden">
            <div class="border-b border-border px-4 py-3">
                <h2 class="text-lg font-semibold">{{ __('Location') }}</h2>
                <p class="text-sm text-muted-foreground">{{ $client->address ?: __('No address provided') }}</p>
            </div>
            @if ($client->hasCoordinates())
                <div id="client-map" class="h-72 w-full" data-lat="{{ $client->latitude }}" data-lng="{{ $client->longitude }}" data-name="{{ $client->fullName() }}"></div>
            @else
                <div class="flex h-72 items-center justify-center bg-muted/30 p-6 text-center text-sm text-muted-foreground">
                    {{ __('Map unavailable — add a valid address to display the client location.') }}
                </div>
            @endif
        </div>
    </div>

    @if ($client->deals->isNotEmpty())
        <div class="card p-6">
            <h2 class="mb-4 text-lg font-semibold">{{ __('Associated Deals') }}</h2>
            <ul class="divide-y divide-border">
                @foreach ($client->deals as $deal)
                    <li class="flex items-center justify-between py-3">
                        <a href="{{ route('deals.show', $deal) }}" class="font-medium hover:underline">{{ $deal->name }}</a>
                        <span class="text-sm text-muted-foreground">{{ __($deal->status->value) }} — {{ number_format($deal->value, 0) }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($client->relatedNotes->isNotEmpty())
        <div class="card p-6">
            <h2 class="mb-4 text-lg font-semibold">{{ __('Notes') }}</h2>
            <ul class="space-y-3">
                @foreach ($client->relatedNotes as $note)
                    <li class="rounded-md border border-border p-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-medium">{{ $note->title }}</span>
                            <span class="text-xs text-muted-foreground">{{ $note->created_at->format('M d, Y') }} — {{ $note->author->name }}</span>
                        </div>
                        <p class="mt-1 text-sm text-muted-foreground">{{ Str::limit($note->content, 120) }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($client->communications->isNotEmpty())
        <div class="card p-6">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg font-semibold">{{ __('Email History') }}</h2>
                <a href="{{ route('communications.index', ['client_id' => $client->id]) }}" class="text-sm text-primary hover:underline">{{ __('View all') }}</a>
            </div>
            <ul class="divide-y divide-border">
                @foreach ($client->communications as $communication)
                    <li class="flex items-center justify-between py-3">
                        <div>
                            <a href="{{ route('communications.show', $communication) }}" class="font-medium hover:underline">{{ $communication->subject }}</a>
                            <p class="text-xs text-muted-foreground">{{ __($communication->direction->label()) }} · {{ $communication->created_at->format('M d, Y') }}</p>
                        </div>
                        <span class="badge {{ $communication->isSent() ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700' }}">{{ __($communication->direction->label()) }}</span>
                    </li>
                @endforeach
            </ul>
            @can('create', App\Models\Communication::class)
                <a href="{{ route('communications.create', ['client_id' => $client->id]) }}" class="btn btn-secondary mt-4">
                    @include('partials.icon', ['name' => 'mail', 'class' => 'h-3.5 w-3.5'])
                    {{ __('Send Email') }}
                </a>
            @endcan
        </div>
    @else
        @can('create', App\Models\Communication::class)
            <div class="card p-6 text-center">
                <p class="mb-3 text-sm text-muted-foreground">{{ __('No email exchanges yet with this client.') }}</p>
                <a href="{{ route('communications.create', ['client_id' => $client->id]) }}" class="btn btn-primary">
                    @include('partials.icon', ['name' => 'mail', 'class' => 'h-3.5 w-3.5'])
                    {{ __('Send First Email') }}
                </a>
            </div>
        @endcan
    @endif

    <a href="{{ route('clients.index') }}" class="btn btn-secondary">{{ __('Back to list') }}</a>
</div>

<!-- Edit Client Modal -->
<div
    x-data="{
        open: @json($errors->any() && old('_method') === 'PUT'),
        action: '{{ old('_method') === 'PUT' ? route('clients.update', old('id', 0)) : '' }}',
        fields: {
            first_name: @js(old('first_name', '')),
            last_name: @js(old('last_name', '')),
            phone: @js(old('phone', '')),
            email: @js(old('email', '')),
            address: @js(old('address', '')),
            notes: @js(old('notes', '')),
            status: @js(old('status', 'Active'))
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
            <h2 class="text-sm font-semibold text-foreground">{{ __('Edit Client') }}</h2>
            <button type="button" @click="open = false" class="rounded-md p-1 text-muted-foreground hover:bg-muted" aria-label="{{ __('Close') }}">
                @include('partials.icon', ['name' => 'x', 'class' => 'h-4 w-4'])
            </button>
        </div>
        <form method="POST" x-bind:action="action" class="p-4 space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" x-bind:value="id">
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('First Name') }}</label>
                    <input type="text" name="first_name" x-model="fields.first_name" required class="input">
                    @error('first_name') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Last Name') }}</label>
                    <input type="text" name="last_name" x-model="fields.last_name" required class="input">
                    @error('last_name') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Phone') }}</label>
                    <input type="text" name="phone" x-model="fields.phone" class="input">
                    @error('phone') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Email') }}</label>
                    <input type="email" name="email" x-model="fields.email" class="input">
                    @error('email') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">{{ __('Address') }}</label>
                <input type="text" name="address" x-model="fields.address" class="input">
                @error('address') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">{{ __('Notes') }}</label>
                <textarea name="notes" rows="3" x-model="fields.notes" class="input"></textarea>
                @error('notes') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">{{ __('Status') }}</label>
                <select name="status" x-model="fields.status" class="input">
                    @foreach (\App\Enums\ClientStatus::cases() as $status)
                        <option value="{{ $status->value }}">{{ __($status->value) }}</option>
                    @endforeach
                </select>
                @error('status') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>
            <div class="flex justify-end gap-2 border-t border-border pt-3">
                <button type="button" @click="open = false" class="btn btn-secondary">{{ __('Cancel') }}</button>
                <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection

@if ($client->hasCoordinates())
    @push('scripts')
        @vite(['resources/js/client-map.js'])
    @endpush
@endif
