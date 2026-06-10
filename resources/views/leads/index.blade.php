@php
    $statusColors = [
        'New' => 'bg-blue-100 text-blue-700',
        'Contacted' => 'bg-amber-100 text-amber-700',
        'Interested' => 'bg-purple-100 text-purple-700',
        'Converted' => 'bg-green-100 text-green-700',
    ];
@endphp

@extends('layouts.app')

@section('title', __('Leads'))

@section('content')
<div class="space-y-4" x-data="{}">
    <div class="page-header flex items-center justify-between">
        <div>
            <h1>{{ __('Leads') }}</h1>
            <p>{{ __('Manage your sales leads') }}</p>
        </div>
        @can('create', App\Models\Lead::class)
            <button type="button" @click="$dispatch('open-create-modal')" class="btn btn-primary">
                @include('partials.icon', ['name' => 'plus', 'class' => 'h-3.5 w-3.5'])
                {{ __('Add Lead') }}
            </button>
        @endcan
    </div>

    <div class="card">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="border-b border-border bg-muted/50">
                    <tr>
                        <th class="table-th">{{ __('Name') }}</th>
                        <th class="table-th">{{ __('Company') }}</th>
                        <th class="table-th">{{ __('Email') }}</th>
                        <th class="table-th">{{ __('Source') }}</th>
                        <th class="table-th">{{ __('Status') }}</th>
                        <th class="table-th text-right">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse ($leads as $lead)
                        <tr class="transition-colors hover:bg-muted/30">
                            <td class="table-td font-medium">{{ $lead->fullName() }}</td>
                            <td class="table-td text-muted-foreground">{{ $lead->company }}</td>
                            <td class="table-td text-muted-foreground">{{ $lead->email }}</td>
                            <td class="table-td text-muted-foreground">{{ $lead->source }}</td>
                            <td class="table-td">
                                <span class="badge {{ $statusColors[$lead->status->value] ?? '' }}">{{ __($lead->status->value) }}</span>
                            </td>
                            <td class="table-td">
                                @include('partials.row-actions', [
                                    'viewUrl' => route('leads.show', $lead),
                                    'editUrl' => auth()->user()->can('update', $lead) ? route('leads.update', $lead) : null,
                                    'deleteUrl' => auth()->user()->can('delete', $lead) ? route('leads.destroy', $lead) : null,
                                    'deleteTitle' => 'Delete Lead',
                                    'deleteMessage' => 'Are you sure you want to delete this lead? This action cannot be undone.',
                                    'editFields' => [
                                        'first_name' => $lead->first_name,
                                        'last_name' => $lead->last_name,
                                        'phone' => $lead->phone ?? '',
                                        'email' => $lead->email ?? '',
                                        'company' => $lead->company ?? '',
                                        'source' => $lead->source ?? '',
                                        'status' => $lead->status->value,
                                    ],
                                    'viewFields' => [
                                        'first_name' => $lead->first_name,
                                        'last_name' => $lead->last_name,
                                        'fullName' => $lead->fullName(),
                                        'phone' => $lead->phone ?? '—',
                                        'email' => $lead->email ?? '—',
                                        'company' => $lead->company ?? '—',
                                        'source' => $lead->source ?? '—',
                                        'status' => $lead->status->value,
                                        'created_at' => $lead->created_at->format('M d, Y'),
                                        'edit_url' => auth()->user()->can('update', $lead) ? route('leads.update', $lead) : null,
                                    ],
                                    'resourceId' => $lead->id,
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-sm text-muted-foreground">{{ __('No leads found') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($leads->hasPages())
            <div class="border-t border-border px-4 py-3">{{ $leads->links() }}</div>
        @endif
    </div>
</div>

<!-- Create Lead Modal -->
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
            <h2 class="text-sm font-semibold text-foreground">{{ __('Add Lead') }}</h2>
            <button type="button" @click="open = false" class="rounded-md p-1 text-muted-foreground hover:bg-muted" aria-label="{{ __('Close') }}">
                @include('partials.icon', ['name' => 'x', 'class' => 'h-4 w-4'])
            </button>
        </div>
        <form method="POST" action="{{ route('leads.store') }}" class="p-4 space-y-4">
            @csrf
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('First Name') }}</label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}" required class="input">
                    @error('first_name') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Last Name') }}</label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}" required class="input">
                    @error('last_name') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Phone') }}</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="input">
                    @error('phone') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Email') }}</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="input">
                    @error('email') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Company') }}</label>
                    <input type="text" name="company" value="{{ old('company') }}" class="input">
                    @error('company') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Source') }}</label>
                    <input type="text" name="source" value="{{ old('source') }}" class="input">
                    @error('source') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">{{ __('Status') }}</label>
                <select name="status" class="input">
                    @foreach (\App\Enums\LeadStatus::cases() as $status)
                        <option value="{{ $status->value }}" @selected(old('status', 'New') === $status->value)>{{ __($status->value) }}</option>
                    @endforeach
                </select>
                @error('status') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>
            <div class="flex justify-end gap-2 border-t border-border pt-3">
                <button type="button" @click="open = false" class="btn btn-secondary">{{ __('Cancel') }}</button>
                <button type="submit" class="btn btn-primary">{{ __('Create') }}</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Lead Modal -->
<div
    x-data="{
        open: @json($errors->any() && old('_method') === 'PUT'),
        action: '{{ old('_method') === 'PUT' ? route('leads.update', old('id', 0)) : '' }}',
        fields: {
            first_name: @js(old('first_name', '')),
            last_name: @js(old('last_name', '')),
            phone: @js(old('phone', '')),
            email: @js(old('email', '')),
            company: @js(old('company', '')),
            source: @js(old('source', '')),
            status: @js(old('status', 'New'))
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
            <h2 class="text-sm font-semibold text-foreground">{{ __('Edit Lead') }}</h2>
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
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Company') }}</label>
                    <input type="text" name="company" x-model="fields.company" class="input">
                    @error('company') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Source') }}</label>
                    <input type="text" name="source" x-model="fields.source" class="input">
                    @error('source') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">{{ __('Status') }}</label>
                <select name="status" x-model="fields.status" class="input">
                    @foreach (\App\Enums\LeadStatus::cases() as $status)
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

<!-- View Lead Modal -->
<div
    x-data="{
        open: false,
        fields: {
            first_name: '',
            last_name: '',
            fullName: '',
            phone: '',
            email: '',
            company: '',
            source: '',
            status: '',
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
    <div class="relative z-10 w-full max-w-md overflow-hidden rounded-lg border border-border bg-card shadow-lg" @click.stop>
        <div class="flex items-center justify-between border-b border-border px-4 py-3 bg-card">
            <div>
                <h2 class="text-sm font-semibold text-foreground" x-text="fields.fullName"></h2>
                <p class="text-xs text-muted-foreground">{{ __('Lead details') }}</p>
            </div>
            <div class="flex items-center gap-2">
                <template x-if="fields.edit_url">
                    <button type="button" @click="open = false; $dispatch('open-edit-modal', { action: fields.edit_url, fields: { first_name: fields.first_name, last_name: fields.last_name, phone: fields.phone === '—' ? '' : fields.phone, email: fields.email === '—' ? '' : fields.email, company: fields.company === '—' ? '' : fields.company, source: fields.source === '—' ? '' : fields.source, status: fields.status }, id: id })" class="btn btn-primary btn-xs py-1 px-2 text-xs">
                        {{ __('Edit') }}
                    </button>
                </template>
                <button type="button" @click="open = false" class="rounded-md p-1 text-muted-foreground hover:bg-muted" aria-label="{{ __('Close') }}">
                    @include('partials.icon', ['name' => 'x', 'class' => 'h-4 w-4'])
                </button>
            </div>
        </div>
        
        <div class="p-6 grid gap-4 grid-cols-2 text-sm">
            <div>
                <p class="text-xs text-muted-foreground">{{ __('Company') }}</p>
                <p class="font-medium" x-text="fields.company"></p>
            </div>
            <div>
                <p class="text-xs text-muted-foreground">{{ __('Status') }}</p>
                <span class="inline-block rounded px-2 py-0.5 text-xs font-semibold mt-1"
                      x-bind:class="fields.status === 'Converted' ? 'bg-green-100 text-green-700' : (fields.status === 'New' ? 'bg-blue-100 text-blue-700' : (fields.status === 'Contacted' ? 'bg-amber-100 text-amber-700' : 'bg-purple-100 text-purple-700'))"
                      x-text="fields.status"></span>
            </div>
            <div>
                <p class="text-xs text-muted-foreground">{{ __('Email') }}</p>
                <p class="font-medium truncate" x-text="fields.email"></p>
            </div>
            <div>
                <p class="text-xs text-muted-foreground">{{ __('Phone') }}</p>
                <p class="font-medium" x-text="fields.phone"></p>
            </div>
            <div>
                <p class="text-xs text-muted-foreground">{{ __('Source') }}</p>
                <p class="font-medium" x-text="fields.source"></p>
            </div>
            <div>
                <p class="text-xs text-muted-foreground">{{ __('Joined') }}</p>
                <p class="font-medium" x-text="fields.created_at"></p>
            </div>
        </div>
        
        <div class="flex justify-end gap-2 border-t border-border p-4 bg-muted/10">
            <button type="button" @click="open = false" class="btn btn-secondary text-sm">{{ __('Close') }}</button>
        </div>
    </div>
</div>
@endsection
