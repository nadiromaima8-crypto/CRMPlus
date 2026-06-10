@extends('layouts.app')
@section('title', $deal->name)
@section('content')
@php
    $currency = auth()->user()->currency;
    $clients = \App\Models\Client::orderBy('first_name')->get();
@endphp
<div class="mx-auto max-w-3xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold">{{ $deal->name }}</h1>
        @can('update', $deal)
            <button type="button" @click="$dispatch('open-edit-modal', { action: '{{ route('deals.update', $deal) }}', fields: { name: @js($deal->name), client_id: @js($deal->client_id ?? ''), value: @js($deal->value), status: @js($deal->status->value), contracts: @js($deal->contracts->map(fn($c) => ['id' => $c->id, 'original_name' => $c->original_name, 'formatted_size' => $c->formattedSize()])) }, id: '{{ $deal->id }}' })" class="btn btn-primary">
                {{ __('Edit') }}
            </button>
        @endcan
    </div>

    <div class="card p-6 grid gap-4 md:grid-cols-2">
        <div><p class="text-sm text-muted-foreground">{{ __('Client') }}</p><p>{{ $deal->clientName() }}</p></div>
        <div><p class="text-sm text-muted-foreground">{{ __('Value') }}</p><p>{{ $currency->format((float) $deal->value) }}</p></div>
        <div><p class="text-sm text-muted-foreground">{{ __('Status') }}</p><p>{{ __($deal->status->value) }}</p></div>
        <div><p class="text-sm text-muted-foreground">{{ __('Joined') }}</p><p>{{ $deal->created_at->format('M d, Y') }}</p></div>
    </div>

    <div class="card p-6">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold">{{ __('Contracts & Documents') }}</h2>
                <p class="text-sm text-muted-foreground">{{ __('Files associated with this deal') }}</p>
            </div>
        </div>

        @if ($deal->contracts->isNotEmpty())
            <ul class="divide-y divide-border">
                @foreach ($deal->contracts as $contract)
                    <li class="flex flex-wrap items-center justify-between gap-3 py-3">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-md bg-muted">
                                @include('partials.icon', ['name' => 'paperclip', 'class' => 'h-4 w-4'])
                            </div>
                            <div>
                                <p class="font-medium">{{ $contract->original_name }}</p>
                                <p class="text-xs text-muted-foreground">
                                    {{ $contract->formattedSize() }} · {{ __('Uploaded') }} {{ $contract->created_at->format('M d, Y') }} {{ __('by') }} {{ $contract->user->name }}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('deals.contracts.download', [$deal, $contract]) }}" class="btn btn-secondary btn-sm">
                                @include('partials.icon', ['name' => 'download', 'class' => 'h-3.5 w-3.5'])
                                {{ __('Download') }}
                            </a>
                            @can('delete', $contract)
                                @include('partials.row-actions', [
                                    'deleteUrl' => route('deals.contracts.destroy', [$deal, $contract]),
                                    'deleteTitle' => 'Delete Contract',
                                    'deleteMessage' => 'Are you sure you want to delete this file?',
                                ])
                            @endcan
                        </div>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-sm text-muted-foreground">{{ __('No contracts uploaded yet.') }}</p>
        @endif

        @can('update', $deal)
            <form method="POST" action="{{ route('deals.contracts.store', $deal) }}" enctype="multipart/form-data" class="mt-6 border-t border-border pt-4">
                @csrf
                <label class="mb-1 block text-sm font-medium">{{ __('Upload files') }}</label>
                <div class="flex flex-wrap items-end gap-3">
                    <input type="file" name="contracts[]" multiple required accept=".pdf,.jpg,.jpeg,.png,.gif,.webp,.doc,.docx" class="input flex-1">
                    <button type="submit" class="btn btn-primary">{{ __('Create') }}</button>
                </div>
                <p class="mt-1 text-xs text-muted-foreground">{{ __('PDF, images, or Word documents — max 10 MB each') }}</p>
            </form>
        @endcan
    </div>

    <a href="{{ route('deals.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
</div>

<!-- Edit Deal Modal -->
<div
    x-data="{
        open: @json($errors->any() && old('_method') === 'PUT'),
        action: '{{ old('_method') === 'PUT' ? route('deals.update', old('id', 0)) : '' }}',
        fields: {
            name: @js(old('name', '')),
            client_id: @js(old('client_id', '')),
            value: @js(old('value', '')),
            status: @js(old('status', 'Negotiation')),
            contracts: @js(old('contracts', []))
        },
        id: '{{ old('id', '') }}'
    }"
    x-show="open"
    x-cloak
    @open-edit-modal.window="open = true; action = $event.detail.action; fields = Object.assign({ contracts: [] }, $event.detail.fields); id = $event.detail.id"
    class="fixed inset-0 z-[200] flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
>
    <div class="absolute inset-0 bg-foreground/20 backdrop-blur-sm" @click="open = false"></div>
    <div class="relative z-10 w-full max-w-lg overflow-hidden rounded-lg border border-border bg-card shadow-lg" @click.stop>
        <div class="flex items-center justify-between border-b border-border px-4 py-3">
            <h2 class="text-sm font-semibold text-foreground">{{ __('Edit Deal') }}</h2>
            <button type="button" @click="open = false" class="rounded-md p-1 text-muted-foreground hover:bg-muted" aria-label="{{ __('Close') }}">
                @include('partials.icon', ['name' => 'x', 'class' => 'h-4 w-4'])
            </button>
        </div>
        <form method="POST" x-bind:action="action" enctype="multipart/form-data" class="p-4 space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" x-bind:value="id">
            <div>
                <label class="mb-1 block text-sm font-medium">{{ __('Deal Name') }}</label>
                <input type="text" name="name" x-model="fields.name" required class="input">
                @error('name') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">{{ __('Client') }}</label>
                <select name="client_id" x-model="fields.client_id" class="input">
                    <option value="">— {{ __('Select client') }} —</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}">{{ $client->fullName() }}</option>
                    @endforeach
                </select>
                @error('client_id') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Value') }}</label>
                    <input type="number" step="0.01" min="0" name="value" x-model="fields.value" required class="input">
                    @error('value') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Status') }}</label>
                    <select name="status" x-model="fields.status" class="input">
                        @foreach (\App\Enums\DealStatus::cases() as $status)
                            <option value="{{ $status->value }}">{{ __($status->value) }}</option>
                        @endforeach
                    </select>
                    @error('status') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">{{ __('Contracts & Documents') }}</label>
                <input type="file" name="contracts[]" multiple accept=".pdf,.jpg,.jpeg,.png,.gif,.webp,.doc,.docx" class="input">
                <p class="mt-1 text-xs text-muted-foreground">{{ __('PDF, images, or Word documents — max 10 MB each') }}</p>
                @error('contracts') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>

            <!-- Existing Files -->
            <template x-if="fields.contracts && fields.contracts.length > 0">
                <div class="rounded-md border border-border p-3">
                    <p class="mb-2 text-sm font-medium">{{ __('Existing files') }}</p>
                    <ul class="space-y-2">
                        <template x-for="contract in fields.contracts" x-bind:key="contract.id">
                            <li class="flex items-center justify-between text-sm">
                                <span class="flex items-center gap-2">
                                    @include('partials.icon', ['name' => 'paperclip', 'class' => 'h-3.5 w-3.5 text-muted-foreground'])
                                    <span x-text="contract.original_name"></span>
                                    <span class="text-xs text-muted-foreground" x-text="'(' + contract.formatted_size + ')'"></span>
                                </span>
                                <div class="flex gap-2">
                                    <a x-bind:href="'/deals/' + id + '/contracts/' + contract.id + '/download'" class="text-xs text-primary hover:underline">{{ __('Download') }}</a>
                                    <form x-bind:action="'/deals/' + id + '/contracts/' + contract.id" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" @click="return confirm('{{ __('Are you sure you want to delete this item? This action cannot be undone.') }}')" class="text-xs text-destructive hover:underline">{{ __('Delete') }}</button>
                                    </form>
                                </div>
                            </li>
                        </template>
                    </ul>
                </div>
            </template>

            <div class="flex justify-end gap-2 border-t border-border pt-3">
                <button type="button" @click="open = false" class="btn btn-secondary">{{ __('Cancel') }}</button>
                <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
