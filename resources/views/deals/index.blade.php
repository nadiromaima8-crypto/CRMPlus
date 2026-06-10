@php
    $statusColors = [
        'Negotiation' => 'bg-blue-100 text-blue-700',
        'Proposal' => 'bg-amber-100 text-amber-700',
        'Won' => 'bg-green-100 text-green-700',
        'Lost' => 'bg-red-100 text-red-700',
    ];
    $currency = auth()->user()->currency;
@endphp

@extends('layouts.app')

@section('title', __('Deals'))

@section('content')
<div class="space-y-4" x-data="{}">
    <div class="page-header flex items-center justify-between">
        <div>
            <h1>{{ __('Deals') }}</h1>
            <p>{{ __('Track your business deals') }}</p>
        </div>
        <div class="flex items-center gap-2">
            @if (auth()->user()->canManageSettings())
                <form action="{{ route('settings.currency') }}" method="POST" class="flex items-center gap-1.5 rounded-md bg-secondary px-2.5 py-1.5">
                    @csrf @method('PUT')
                    <span class="text-xs font-medium">{{ __('Currency') }}:</span>
                    <select name="currency" onchange="this.form.submit()" class="bg-transparent text-xs font-semibold focus:outline-none">
                        @foreach (\App\Enums\Currency::cases() as $c)
                            <option value="{{ $c->value }}" @selected($currency === $c)>{{ $c->value }}</option>
                        @endforeach
                    </select>
                </form>
            @endif
            @can('create', App\Models\Deal::class)
                <button type="button" @click="$dispatch('open-create-modal')" class="btn btn-primary">
                    @include('partials.icon', ['name' => 'plus', 'class' => 'h-3.5 w-3.5'])
                    {{ __('Add Deal') }}
                </button>
            @endcan
        </div>
    </div>

    <div class="grid gap-3 md:grid-cols-3">
        <div class="card p-3">
            <p class="text-xs text-muted-foreground">{{ __('Total Pipeline') }}</p>
            <p class="text-lg font-bold">{{ $currency->format((float) $totalValue) }}</p>
        </div>
        <div class="card p-3">
            <p class="text-xs text-muted-foreground">{{ __('Won Deals') }}</p>
            <p class="text-lg font-bold text-green-600">{{ $currency->format((float) $wonValue) }}</p>
        </div>
        <div class="card p-3">
            <p class="text-xs text-muted-foreground">{{ __('In Progress') }}</p>
            <p class="text-lg font-bold">{{ $currency->format((float) max(0, $totalValue - $wonValue - $lostValue)) }}</p>
        </div>
    </div>

    <div class="card">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="border-b border-border bg-muted/50">
                    <tr>
                        <th class="table-th">{{ __('Deal Name') }}</th>
                        <th class="table-th">{{ __('Client') }}</th>
                        <th class="table-th">{{ __('Value') }}</th>
                        <th class="table-th">{{ __('Status') }}</th>
                        <th class="table-th text-right">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse ($deals as $deal)
                        <tr class="transition-colors hover:bg-muted/30">
                            <td class="table-td font-medium">{{ $deal->name }}</td>
                            <td class="table-td text-muted-foreground">{{ $deal->clientName() }}</td>
                            <td class="table-td font-medium">{{ $currency->format((float) $deal->value) }}</td>
                            <td class="table-td">
                                <span class="badge {{ $statusColors[$deal->status->value] ?? '' }}">{{ __($deal->status->value) }}</span>
                            </td>
                            <td class="table-td">
                                @include('partials.row-actions', [
                                    'viewUrl' => route('deals.show', $deal),
                                    'editUrl' => auth()->user()->can('update', $deal) ? route('deals.update', $deal) : null,
                                    'deleteUrl' => auth()->user()->can('delete', $deal) ? route('deals.destroy', $deal) : null,
                                    'deleteTitle' => 'Delete Deal',
                                    'deleteMessage' => 'Are you sure you want to delete this deal? This action cannot be undone.',
                                    'editFields' => [
                                        'name' => $deal->name,
                                        'client_id' => $deal->client_id ?? '',
                                        'value' => $deal->value,
                                        'status' => $deal->status->value,
                                        'contracts' => $deal->contracts->map(fn($c) => [
                                            'id' => $c->id,
                                            'original_name' => $c->original_name,
                                            'formatted_size' => $c->formattedSize()
                                        ])->toArray(),
                                    ],
                                    'viewFields' => [
                                        'name' => $deal->name,
                                        'client_name' => $deal->clientName(),
                                        'client_id' => $deal->client_id ?? '',
                                        'value' => $currency->format((float) $deal->value),
                                        'status' => $deal->status->value,
                                        'created_at' => $deal->created_at->format('M d, Y'),
                                        'edit_url' => auth()->user()->can('update', $deal) ? route('deals.update', $deal) : null,
                                        'contracts' => $deal->contracts->map(fn($c) => [
                                            'id' => $c->id,
                                            'original_name' => $c->original_name,
                                            'formatted_size' => $c->formattedSize(),
                                            'created_at' => $c->created_at->format('M d, Y'),
                                            'user_name' => $c->user->name ?? '—',
                                            'download_url' => route('deals.contracts.download', [$deal, $c]),
                                            'delete_url' => auth()->user()->can('delete', $c) ? route('deals.contracts.destroy', [$deal, $c]) : null,
                                        ])->all(),
                                        'upload_url' => auth()->user()->can('update', $deal) ? route('deals.contracts.store', $deal) : null,
                                    ],
                                    'resourceId' => $deal->id,
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-sm text-muted-foreground">{{ __('No deals found') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($deals->hasPages())
            <div class="border-t border-border px-4 py-3">{{ $deals->links() }}</div>
        @endif
    </div>
</div>

<!-- Create Deal Modal -->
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
            <h2 class="text-sm font-semibold text-foreground">{{ __('Add Deal') }}</h2>
            <button type="button" @click="open = false" class="rounded-md p-1 text-muted-foreground hover:bg-muted" aria-label="{{ __('Close') }}">
                @include('partials.icon', ['name' => 'x', 'class' => 'h-4 w-4'])
            </button>
        </div>
        <form method="POST" action="{{ route('deals.store') }}" enctype="multipart/form-data" class="p-4 space-y-4">
            @csrf
            <div>
                <label class="mb-1 block text-sm font-medium">{{ __('Deal Name') }}</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="input">
                @error('name') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">{{ __('Client') }}</label>
                <select name="client_id" class="input">
                    <option value="">— {{ __('Select client') }} —</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" @selected(old('client_id') == $client->id)>{{ $client->fullName() }}</option>
                    @endforeach
                </select>
                @error('client_id') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Value') }}</label>
                    <input type="number" step="0.01" min="0" name="value" value="{{ old('value') }}" required class="input">
                    @error('value') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Status') }}</label>
                    <select name="status" class="input">
                        @foreach (\App\Enums\DealStatus::cases() as $status)
                            <option value="{{ $status->value }}" @selected(old('status', 'Negotiation') === $status->value)>{{ __($status->value) }}</option>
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
            <div class="flex justify-end gap-2 border-t border-border pt-3">
                <button type="button" @click="open = false" class="btn btn-secondary">{{ __('Cancel') }}</button>
                <button type="submit" class="btn btn-primary">{{ __('Create') }}</button>
            </div>
        </form>
    </div>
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

<!-- View Deal Modal -->
<div
    x-data="{
        open: false,
        fields: {
            name: '',
            client_name: '',
            client_id: '',
            value: '',
            status: '',
            created_at: '',
            edit_url: null,
            contracts: [],
            upload_url: null
        },
        id: ''
    }"
    x-show="open"
    x-cloak
    @open-view-modal.window="open = true; fields = Object.assign({ contracts: [] }, $event.detail.fields); id = $event.detail.id"
    class="fixed inset-0 z-[200] flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
>
    <div class="absolute inset-0 bg-foreground/20 backdrop-blur-sm" @click="open = false"></div>
    <div class="relative z-10 w-full max-w-lg overflow-hidden rounded-lg border border-border bg-card shadow-lg" @click.stop>
        <div class="flex items-center justify-between border-b border-border px-4 py-3 bg-card">
            <div>
                <h2 class="text-sm font-semibold text-foreground" x-text="fields.name"></h2>
                <p class="text-xs text-muted-foreground">{{ __('Deal details') }}</p>
            </div>
            <div class="flex items-center gap-2">
                <template x-if="fields.edit_url">
                    <button type="button" @click="open = false; $dispatch('open-edit-modal', { action: fields.edit_url, fields: { name: fields.name, client_id: fields.client_id, value: fields.value.replace(/[^0-9.]/g, ''), status: fields.status, contracts: fields.contracts }, id: id })" class="btn btn-primary btn-xs py-1 px-2 text-xs">
                        {{ __('Edit') }}
                    </button>
                </template>
                <button type="button" @click="open = false" class="rounded-md p-1 text-muted-foreground hover:bg-muted" aria-label="{{ __('Close') }}">
                    @include('partials.icon', ['name' => 'x', 'class' => 'h-4 w-4'])
                </button>
            </div>
        </div>
        
        <div class="p-6 space-y-4 text-sm">
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <p class="text-xs text-muted-foreground">{{ __('Client') }}</p>
                    <p class="font-medium" x-text="fields.client_name"></p>
                </div>
                <div>
                    <p class="text-xs text-muted-foreground">{{ __('Value') }}</p>
                    <p class="font-medium" x-text="fields.value"></p>
                </div>
                <div>
                    <p class="text-xs text-muted-foreground">{{ __('Status') }}</p>
                    <span class="inline-block rounded px-2 py-0.5 text-xs font-semibold mt-1"
                          x-bind:class="fields.status === 'Won' ? 'bg-green-100 text-green-700' : (fields.status === 'Lost' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700')"
                          x-text="fields.status"></span>
                </div>
                <div>
                    <p class="text-xs text-muted-foreground">{{ __('Joined') }}</p>
                    <p class="font-medium" x-text="fields.created_at"></p>
                </div>
            </div>
            
            <div class="border-t border-border pt-4">
                <h3 class="font-semibold mb-2">{{ __('Contracts & Documents') }}</h3>
                
                <template x-if="fields.contracts && fields.contracts.length > 0">
                    <ul class="divide-y divide-border">
                        <template x-for="contract in fields.contracts" x-bind:key="contract.id">
                            <li class="flex items-center justify-between py-2 text-xs">
                                <div class="flex items-center gap-2">
                                    @include('partials.icon', ['name' => 'paperclip', 'class' => 'h-3.5 w-3.5 text-muted-foreground'])
                                    <div>
                                        <p class="font-medium" x-text="contract.original_name"></p>
                                        <p class="text-[10px] text-muted-foreground" x-text="contract.formatted_size + ' · ' + '{{ __('Uploaded') }} ' + contract.created_at + ' {{ __('by') }} ' + contract.user_name"></p>
                                    </div>
                                </div>
                                <div class="flex gap-2 shrink-0">
                                    <a x-bind:href="contract.download_url" class="text-xs text-primary hover:underline">{{ __('Download') }}</a>
                                    <template x-if="contract.delete_url">
                                        <form x-bind:action="contract.delete_url" method="POST" class="inline" @submit="return confirm('{{ __('Are you sure you want to delete this item? This action cannot be undone.') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs text-destructive hover:underline">{{ __('Delete') }}</button>
                                        </form>
                                    </template>
                                </div>
                            </li>
                        </template>
                    </ul>
                </template>
                <template x-if="!fields.contracts || fields.contracts.length === 0">
                    <p class="text-xs text-muted-foreground">{{ __('No contracts uploaded yet.') }}</p>
                </template>
                
                <template x-if="fields.upload_url">
                    <form method="POST" x-bind:action="fields.upload_url" enctype="multipart/form-data" class="mt-4 border-t border-border pt-3">
                        @csrf
                        <label class="mb-1 block text-xs font-medium">{{ __('Upload files') }}</label>
                        <div class="flex items-center gap-2">
                            <input type="file" name="contracts[]" multiple required accept=".pdf,.jpg,.jpeg,.png,.gif,.webp,.doc,.docx" class="input text-xs py-1 px-2 flex-1">
                            <button type="submit" class="btn btn-primary btn-xs py-1.5 px-3">{{ __('Create') }}</button>
                        </div>
                    </form>
                </template>
            </div>
        </div>
        
        <div class="flex justify-end gap-2 border-t border-border p-4 bg-muted/10">
            <button type="button" @click="open = false" class="btn btn-secondary text-sm">{{ __('Close') }}</button>
        </div>
    </div>
</div>
@endsection
