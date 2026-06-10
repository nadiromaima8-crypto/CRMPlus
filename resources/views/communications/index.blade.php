@extends('layouts.app')

@section('title', __('Communications'))

@section('content')
<div class="space-y-4" x-data="{}">
    <div class="page-header flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1>{{ __('Communications') }}</h1>
            <p>{{ __('Send and manage email exchanges with clients') }}</p>
        </div>
        @can('create', App\Models\Communication::class)
            <button type="button" @click="$dispatch('open-compose-email-modal', { client_id: '' })" class="btn btn-primary">
                @include('partials.icon', ['name' => 'mail', 'class' => 'h-3.5 w-3.5'])
                {{ __('Compose Email') }}
            </button>
        @endcan
    </div>

    <div class="flex flex-wrap gap-2">
        <a href="{{ route('communications.index') }}" class="btn {{ ! $direction ? 'btn-primary' : 'btn-secondary' }}">{{ __('All') }}</a>
        <a href="{{ route('communications.index', ['direction' => 'sent']) }}" class="btn {{ $direction === 'sent' ? 'btn-primary' : 'btn-secondary' }}">{{ __('Sent') }}</a>
        <a href="{{ route('communications.index', ['direction' => 'received']) }}" class="btn {{ $direction === 'received' ? 'btn-primary' : 'btn-secondary' }}">
            {{ __('Inbox') }}
            @if ($unreadCount > 0)
                <span class="ml-1 rounded-full bg-red-500 px-1.5 py-0.5 text-[10px] text-white">{{ $unreadCount }}</span>
            @endif
        </a>
    </div>

    <div class="card p-4">
        <form method="GET" action="{{ route('communications.index') }}" class="grid gap-3 md:grid-cols-4">
            @if ($direction)
                <input type="hidden" name="direction" value="{{ $direction }}">
            @endif
            <div class="md:col-span-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="{{ __('Search subject, content, email...') }}" class="input">
            </div>
            <div>
                <select name="client_id" class="input">
                    <option value="">{{ __('All clients') }}</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" @selected($clientId == $client->id)>{{ $client->fullName() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit" class="btn btn-secondary w-full">{{ __('Filter') }}</button>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="border-b border-border bg-muted/50">
                    <tr>
                        <th class="table-th">{{ __('Direction') }}</th>
                        <th class="table-th">{{ __('Client') }}</th>
                        <th class="table-th">{{ __('Subject') }}</th>
                        <th class="table-th">From / To</th>
                        <th class="table-th">{{ __('Date') }}</th>
                        <th class="table-th text-right">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse ($communications as $communication)
                        <tr class="transition-colors hover:bg-muted/30 {{ $communication->isReceived() && ! $communication->read ? 'bg-primary/5 font-medium' : '' }}">
                            <td class="table-td">
                                <span class="badge {{ $communication->isSent() ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700' }}">
                                    {{ __($communication->direction->label()) }}
                                </span>
                            </td>
                            <td class="table-td">
                                <a href="{{ route('clients.show', $communication->client) }}" class="hover:underline">{{ $communication->client->fullName() }}</a>
                            </td>
                            <td class="table-td max-w-xs truncate">{{ $communication->subject }}</td>
                            <td class="table-td text-xs text-muted-foreground">
                                {{ $communication->from_email }} → {{ $communication->to_email }}
                            </td>
                            <td class="table-td text-muted-foreground">{{ $communication->created_at->format('M d, Y H:i') }}</td>
                            <td class="table-td">
                                @include('partials.row-actions', [
                                    'viewUrl' => route('communications.show', $communication),
                                    'deleteUrl' => auth()->user()->can('delete', $communication) ? route('communications.destroy', $communication) : null,
                                    'deleteTitle' => 'Delete Message',
                                    'deleteMessage' => 'Are you sure you want to delete this message?',
                                    'viewFields' => [
                                        'subject' => $communication->subject,
                                        'direction_label' => __($communication->direction->label()),
                                        'is_sent' => $communication->isSent(),
                                        'unread' => $communication->isReceived() && ! $communication->read,
                                        'client_id' => $communication->client_id,
                                        'client_name' => $communication->client->fullName(),
                                        'client_url' => route('clients.show', $communication->client),
                                        'created_at' => $communication->created_at->format('M d, Y H:i'),
                                        'from_email' => $communication->from_email,
                                        'to_email' => $communication->to_email,
                                        'body' => $communication->body,
                                        'can_reply' => auth()->user()->can('create', App\Models\Communication::class),
                                    ],
                                    'resourceId' => $communication->id,
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-sm text-muted-foreground">{{ __('No messages found') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($communications->hasPages())
            <div class="border-t border-border px-4 py-3">{{ $communications->links() }}</div>
        @endif
    </div>
</div>

<!-- Compose Email Modal -->
<div
    x-data="{ open: @json($errors->any()), fields: { client_id: @js(old('client_id', $selectedClientId ?? '')), subject: @js(old('subject', '')), body: @js(old('body', '')) } }"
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
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}">{{ $client->fullName() }} ({{ $client->email ?: __('no email') }})</option>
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

<!-- View Communication Modal -->
<div
    x-data="{
        open: false,
        fields: {
            subject: '',
            direction_label: '',
            is_sent: false,
            unread: false,
            client_id: '',
            client_name: '',
            client_url: '',
            created_at: '',
            from_email: '',
            to_email: '',
            body: '',
            can_reply: false
        },
        id: ''
    }"
    x-show="open"
    x-cloak
    @open-view-modal.window="open = true; fields = Object.assign({}, $event.detail.fields); id = $event.detail.id; markAsRead(id)"
    class="fixed inset-0 z-[200] flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
>
    <div class="absolute inset-0 bg-foreground/20 backdrop-blur-sm" @click="open = false"></div>
    <div class="relative z-10 w-full max-w-lg overflow-hidden rounded-lg border border-border bg-card shadow-lg" @click.stop>
        <div class="flex items-center justify-between border-b border-border px-4 py-3 bg-card">
            <div>
                <div class="mb-1 flex items-center gap-2">
                    <span class="badge" x-bind:class="fields.is_sent ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700'" x-text="fields.direction_label"></span>
                    <template x-if="fields.unread">
                        <span class="badge bg-amber-100 text-amber-700">{{ __('Unread') }}</span>
                    </template>
                </div>
                <h2 class="text-sm font-semibold text-foreground" x-text="fields.subject"></h2>
            </div>
            <div class="flex items-center gap-2">
                <template x-if="fields.can_reply">
                    <button type="button" @click="open = false; $dispatch('open-compose-email-modal', { client_id: fields.client_id })" class="btn btn-primary btn-xs py-1 px-2 text-xs">
                        {{ __('Reply') }}
                    </button>
                </template>
                <button type="button" @click="open = false" class="rounded-md p-1 text-muted-foreground hover:bg-muted" aria-label="{{ __('Close') }}">
                    @include('partials.icon', ['name' => 'x', 'class' => 'h-4 w-4'])
                </button>
            </div>
        </div>
        
        <div class="p-6 space-y-4 text-sm">
            <div class="grid gap-3 grid-cols-2 text-xs text-muted-foreground border-b border-border pb-3">
                <div><span>{{ __('Client') }}:</span> <a x-bind:href="fields.client_url" class="font-medium hover:underline text-primary" x-text="fields.client_name"></a></div>
                <div><span>{{ __('Date') }}:</span> <span class="text-foreground" x-text="fields.created_at"></span></div>
                <div><span>{{ __('From') }}:</span> <span class="text-foreground" x-text="fields.from_email"></span></div>
                <div><span>{{ __('To') }}:</span> <span class="text-foreground" x-text="fields.to_email"></span></div>
            </div>
            <div class="whitespace-pre-wrap leading-relaxed py-2 max-h-[40vh] overflow-y-auto" x-text="fields.body"></div>
        </div>
        
        <div class="flex justify-end gap-2 border-t border-border p-4 bg-muted/10">
            <button type="button" @click="open = false" class="btn btn-secondary text-sm">{{ __('Close') }}</button>
        </div>
    </div>
</div>

<script>
function markAsRead(id) {
    if (!id) return;
    fetch('/communications/' + id + '/read', {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    }).then(res => {
        if (res.ok) {
            // Marked on server successfully
        }
    });
}
</script>
@endsection
