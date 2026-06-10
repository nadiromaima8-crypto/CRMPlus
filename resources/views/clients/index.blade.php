@php
    $statusColors = [
        'Active' => 'bg-green-100 text-green-700',
        'Inactive' => 'bg-gray-100 text-gray-700',
        'Pending' => 'bg-amber-100 text-amber-700',
    ];
@endphp

@extends('layouts.app')

@section('title', __('Clients'))

@section('content')
<div class="space-y-4" x-data="{}">
    <div class="page-header flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1>{{ __('Clients') }}</h1>
            <p>{{ __('Manage your client relationships') }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @can('export', App\Models\Client::class)
                <a href="{{ route('clients.export', request()->only('search')) }}" class="btn btn-secondary">
                    @include('partials.icon', ['name' => 'download', 'class' => 'h-3.5 w-3.5'])
                    {{ __('Export Excel') }}
                </a>
            @endcan
            @can('create', App\Models\Client::class)
                <button type="button" @click="$dispatch('open-create-modal')" class="btn btn-primary">
                    @include('partials.icon', ['name' => 'plus', 'class' => 'h-3.5 w-3.5'])
                    {{ __('Add Client') }}
                </button>
            @endcan
        </div>
    </div>

    <div class="card">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="border-b border-border bg-muted/50">
                    <tr>
                        <th class="table-th">{{ __('First Name') }}</th>
                        <th class="table-th">{{ __('Last Name') }}</th>
                        <th class="table-th">{{ __('Phone') }}</th>
                        <th class="table-th">{{ __('Email') }}</th>
                        <th class="table-th">{{ __('Status') }}</th>
                        <th class="table-th text-right">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse ($clients as $client)
                        <tr class="transition-colors hover:bg-muted/30">
                            <td class="table-td font-medium">{{ $client->first_name }}</td>
                            <td class="table-td">{{ $client->last_name }}</td>
                            <td class="table-td text-muted-foreground">{{ $client->phone }}</td>
                            <td class="table-td text-muted-foreground">{{ $client->email }}</td>
                            <td class="table-td">
                                <span class="badge {{ $statusColors[$client->status->value] ?? '' }}">{{ __($client->status->value) }}</span>
                            </td>
                            <td class="table-td">
                                @include('partials.row-actions', [
                                    'viewUrl' => route('clients.show', $client),
                                    'editUrl' => auth()->user()->can('update', $client) ? route('clients.update', $client) : null,
                                    'deleteUrl' => auth()->user()->can('delete', $client) ? route('clients.destroy', $client) : null,
                                    'deleteTitle' => 'Delete Client',
                                    'deleteMessage' => 'Are you sure you want to delete this client? This action cannot be undone.',
                                    'editFields' => [
                                        'first_name' => $client->first_name,
                                        'last_name' => $client->last_name,
                                        'phone' => $client->phone ?? '',
                                        'email' => $client->email ?? '',
                                        'address' => $client->address ?? '',
                                        'notes' => $client->notes ?? '',
                                        'status' => $client->status->value,
                                    ],
                                    'viewFields' => [
                                        'first_name' => $client->first_name,
                                        'last_name' => $client->last_name,
                                        'fullName' => $client->fullName(),
                                        'phone' => $client->phone ?? '—',
                                        'email' => $client->email ?? '—',
                                        'address' => $client->address ?? '—',
                                        'status' => $client->status->value,
                                        'notes' => $client->notes ?? '',
                                        'created_at' => $client->created_at->format('M d, Y'),
                                        'has_coordinates' => $client->hasCoordinates(),
                                        'latitude' => $client->latitude,
                                        'longitude' => $client->longitude,
                                        'export_pdf_url' => route('clients.export-pdf', $client),
                                        'edit_url' => auth()->user()->can('update', $client) ? route('clients.update', $client) : null,
                                        'deals' => $client->deals->map(fn ($deal) => [
                                            'name' => $deal->name,
                                            'status' => __($deal->status->value),
                                            'value' => number_format($deal->value, 0),
                                            'url' => route('deals.show', $deal)
                                        ])->all(),
                                        'related_notes' => $client->relatedNotes->map(fn ($note) => [
                                            'title' => $note->title,
                                            'content' => \Illuminate\Support\Str::limit($note->content, 120),
                                            'created_at' => $note->created_at->format('M d, Y'),
                                            'author_name' => $note->author->name,
                                        ])->all(),
                                        'communications' => $client->communications->map(fn ($comm) => [
                                            'subject' => $comm->subject,
                                            'direction' => __($comm->direction->label()),
                                            'created_at' => $comm->created_at->format('M d, Y'),
                                            'is_sent' => $comm->isSent(),
                                            'url' => route('communications.show', $comm)
                                        ])->all(),
                                        'send_email_url' => route('communications.create', ['client_id' => $client->id]),
                                        'can_create_communication' => auth()->user()->can('create', App\Models\Communication::class),
                                    ],
                                    'resourceId' => $client->id,
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-sm text-muted-foreground">{{ __('No clients found') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($clients->hasPages())
            <div class="border-t border-border px-4 py-3">{{ $clients->links() }}</div>
        @endif
    </div>
</div>

<!-- Create Client Modal -->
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
            <h2 class="text-sm font-semibold text-foreground">{{ __('Add Client') }}</h2>
            <button type="button" @click="open = false" class="rounded-md p-1 text-muted-foreground hover:bg-muted" aria-label="{{ __('Close') }}">
                @include('partials.icon', ['name' => 'x', 'class' => 'h-4 w-4'])
            </button>
        </div>
        <form method="POST" action="{{ route('clients.store') }}" class="p-4 space-y-4">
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
            <div>
                <label class="mb-1 block text-sm font-medium">{{ __('Address') }}</label>
                <input type="text" name="address" value="{{ old('address') }}" class="input">
                @error('address') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">{{ __('Notes') }}</label>
                <textarea name="notes" rows="3" class="input">{{ old('notes') }}</textarea>
                @error('notes') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">{{ __('Status') }}</label>
                <select name="status" class="input">
                    @foreach (\App\Enums\ClientStatus::cases() as $status)
                        <option value="{{ $status->value }}" @selected(old('status', 'Active') === $status->value)>{{ __($status->value) }}</option>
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

<!-- View Client Modal -->
<div
    x-data="{
        open: false,
        fields: {
            first_name: '',
            last_name: '',
            fullName: '',
            phone: '',
            email: '',
            address: '',
            status: '',
            notes: '',
            created_at: '',
            has_coordinates: false,
            latitude: null,
            longitude: null,
            export_pdf_url: '',
            edit_url: null,
            deals: [],
            related_notes: [],
            communications: [],
            send_email_url: '',
            can_create_communication: false
        },
        id: ''
    }"
    x-show="open"
    x-cloak
    @open-view-modal.window="open = true; fields = Object.assign({ deals: [], related_notes: [], communications: [] }, $event.detail.fields); id = $event.detail.id"
    class="fixed inset-0 z-[200] flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
>
    <div class="absolute inset-0 bg-foreground/20 backdrop-blur-sm" @click="open = false"></div>
    <div class="relative z-10 w-full max-w-3xl max-h-[90vh] overflow-y-auto rounded-lg border border-border bg-card shadow-lg" @click.stop>
        <div class="flex items-center justify-between border-b border-border px-4 py-3 sticky top-0 bg-card z-10">
            <div>
                <h2 class="text-lg font-bold text-foreground" x-text="fields.fullName"></h2>
                <p class="text-xs text-muted-foreground">{{ __('Client details') }}</p>
            </div>
            <div class="flex items-center gap-2">
                <template x-if="fields.export_pdf_url">
                    <a x-bind:href="fields.export_pdf_url" class="btn btn-secondary btn-xs py-1 px-2 text-xs flex items-center gap-1">
                        @include('partials.icon', ['name' => 'download', 'class' => 'h-3 w-3'])
                        {{ __('Export PDF') }}
                    </a>
                </template>
                <template x-if="fields.edit_url">
                    <button type="button" @click="open = false; $dispatch('open-edit-modal', { action: fields.edit_url, fields: { first_name: fields.first_name, last_name: fields.last_name, phone: fields.phone === '—' ? '' : fields.phone, email: fields.email === '—' ? '' : fields.email, address: fields.address === '—' ? '' : fields.address, notes: fields.notes, status: fields.status }, id: id })" class="btn btn-primary btn-xs py-1 px-2 text-xs">
                        {{ __('Edit') }}
                    </button>
                </template>
                <button type="button" @click="open = false" class="rounded-md p-1 text-muted-foreground hover:bg-muted" aria-label="{{ __('Close') }}">
                    @include('partials.icon', ['name' => 'x', 'class' => 'h-4 w-4'])
                </button>
            </div>
        </div>
        
        <div class="p-6 space-y-6">
            <div class="grid gap-6 md:grid-cols-2">
                <div class="space-y-4">
                    <h3 class="text-sm font-semibold border-b border-border pb-1">{{ __('Profile Information') }}</h3>
                    <div class="grid gap-4 grid-cols-2 text-sm">
                        <div>
                            <p class="text-xs text-muted-foreground">{{ __('Phone') }}</p>
                            <p class="font-medium" x-text="fields.phone"></p>
                        </div>
                        <div>
                            <p class="text-xs text-muted-foreground">{{ __('Email') }}</p>
                            <p class="font-medium truncate" x-text="fields.email"></p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-xs text-muted-foreground">{{ __('Address') }}</p>
                            <p class="font-medium" x-text="fields.address"></p>
                        </div>
                        <div>
                            <p class="text-xs text-muted-foreground">{{ __('Status') }}</p>
                            <span class="inline-block rounded px-2 py-0.5 text-xs font-semibold mt-1" 
                                  x-bind:class="fields.status === 'Active' ? 'bg-green-100 text-green-700' : (fields.status === 'Inactive' ? 'bg-gray-100 text-gray-700' : 'bg-amber-100 text-amber-700')"
                                  x-text="fields.status"></span>
                        </div>
                        <div>
                            <p class="text-xs text-muted-foreground">{{ __('Joined') }}</p>
                            <p class="font-medium" x-text="fields.created_at"></p>
                        </div>
                        <template x-if="fields.notes">
                            <div class="col-span-2">
                                <p class="text-xs text-muted-foreground">{{ __('Remarks') }}</p>
                                <p class="font-medium whitespace-pre-wrap" x-text="fields.notes"></p>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="text-sm font-semibold border-b border-border pb-1">{{ __('Location') }}</h3>
                    <div class="border border-border rounded-md overflow-hidden bg-muted/20">
                        <template x-if="fields.has_coordinates">
                            <div id="client-modal-map" class="h-48 w-full"></div>
                        </template>
                        <template x-if="!fields.has_coordinates">
                            <div class="flex h-48 items-center justify-center p-6 text-center text-xs text-muted-foreground">
                                {{ __('Map unavailable — add a valid address to display the client location.') }}
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Associated Deals -->
            <div class="space-y-3" x-show="fields.deals && fields.deals.length > 0">
                <h3 class="text-sm font-semibold border-b border-border pb-1">{{ __('Associated Deals') }}</h3>
                <ul class="divide-y divide-border text-sm">
                    <template x-for="deal in fields.deals">
                        <li class="flex items-center justify-between py-2">
                            <a x-bind:href="deal.url" class="font-medium hover:underline text-primary" x-text="deal.name"></a>
                            <span class="text-xs text-muted-foreground" x-text="deal.status + ' — ' + deal.value"></span>
                        </li>
                    </template>
                </ul>
            </div>

            <!-- Notes -->
            <div class="space-y-3" x-show="fields.related_notes && fields.related_notes.length > 0">
                <h3 class="text-sm font-semibold border-b border-border pb-1">{{ __('Notes') }}</h3>
                <div class="space-y-2">
                    <template x-for="note in fields.related_notes">
                        <div class="rounded-md border border-border p-3 text-xs bg-muted/10">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-medium" x-text="note.title"></span>
                                <span class="text-[10px] text-muted-foreground" x-text="note.created_at + ' — ' + note.author_name"></span>
                            </div>
                            <p class="mt-1 text-muted-foreground" x-text="note.content"></p>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Email History -->
            <div class="space-y-3">
                <div class="flex items-center justify-between border-b border-border pb-1">
                    <h3 class="text-sm font-semibold">{{ __('Email History') }}</h3>
                    <template x-if="fields.can_create_communication">
                        <button type="button" @click="open = false; $dispatch('open-compose-email-modal', { client_id: id })" class="text-xs text-primary hover:underline flex items-center gap-1">
                            @include('partials.icon', ['name' => 'mail', 'class' => 'h-3 w-3'])
                            {{ __('Send Email') }}
                        </button>
                    </template>
                </div>
                
                <template x-if="fields.communications && fields.communications.length > 0">
                    <ul class="divide-y divide-border text-sm">
                        <template x-for="comm in fields.communications">
                            <li class="flex items-center justify-between py-2">
                                <div>
                                    <a x-bind:href="comm.url" class="font-medium hover:underline text-primary" x-text="comm.subject"></a>
                                    <p class="text-[10px] text-muted-foreground" x-text="comm.direction + ' · ' + comm.created_at"></p>
                                </div>
                                <span class="badge" x-bind:class="comm.is_sent ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700'" x-text="comm.direction"></span>
                            </li>
                        </template>
                    </ul>
                </template>
                <template x-if="!fields.communications || fields.communications.length === 0">
                    <p class="text-xs text-muted-foreground py-2 text-center">{{ __('No email exchanges yet with this client.') }}</p>
                </template>
            </div>
        </div>
        
        <div class="flex justify-end gap-2 border-t border-border p-4 bg-muted/10">
            <button type="button" @click="open = false" class="btn btn-secondary text-sm">{{ __('Close') }}</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    @vite(['resources/js/client-map.js'])
@endpush
