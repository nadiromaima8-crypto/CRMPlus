@extends('layouts.app')
@section('title', $lead->fullName())
@section('content')
<div class="mx-auto max-w-2xl space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">{{ $lead->fullName() }}</h1>
        <button type="button" @click="$dispatch('open-edit-modal', { action: '{{ route('leads.update', $lead) }}', fields: { first_name: @js($lead->first_name), last_name: @js($lead->last_name), phone: @js($lead->phone ?? ''), email: @js($lead->email ?? ''), company: @js($lead->company ?? ''), source: @js($lead->source ?? ''), status: @js($lead->status->value) }, id: '{{ $lead->id }}' })" class="btn btn-primary">
            {{ __('Edit') }}
        </button>
    </div>
    <div class="card p-6 grid gap-4 md:grid-cols-2">
        <div><p class="text-sm text-muted-foreground">{{ __('Company') }}</p><p>{{ $lead->company ?: '—' }}</p></div>
        <div><p class="text-sm text-muted-foreground">{{ __('Status') }}</p><p>{{ __($lead->status->value) }}</p></div>
        <div><p class="text-sm text-muted-foreground">{{ __('Email') }}</p><p>{{ $lead->email ?: '—' }}</p></div>
        <div><p class="text-sm text-muted-foreground">{{ __('Phone') }}</p><p>{{ $lead->phone ?: '—' }}</p></div>
        <div><p class="text-sm text-muted-foreground">{{ __('Source') }}</p><p>{{ $lead->source ?: '—' }}</p></div>
        <div><p class="text-sm text-muted-foreground">{{ __('Joined') }}</p><p>{{ $lead->created_at->format('M d, Y') }}</p></div>
    </div>
    <a href="{{ route('leads.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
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
@endsection
