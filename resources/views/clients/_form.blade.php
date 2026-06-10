@extends('layouts.app')

@section('title', isset($client) ? 'Edit Client' : 'Add Client')

@section('content')
<div class="mx-auto max-w-2xl space-y-6">
    <div>
        <h1 class="text-2xl font-bold">{{ isset($client) ? 'Edit Client' : 'Add Client' }}</h1>
    </div>
    <div class="card p-6">
        <form method="POST" action="{{ isset($client) ? route('clients.update', $client) : route('clients.store') }}" class="space-y-4">
            @csrf
            @if (isset($client)) @method('PUT') @endif
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">First Name</label>
                    <input type="text" name="first_name" value="{{ old('first_name', $client->first_name ?? '') }}" required class="input">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Last Name</label>
                    <input type="text" name="last_name" value="{{ old('last_name', $client->last_name ?? '') }}" required class="input">
                </div>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $client->phone ?? '') }}" class="input">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Email</label>
                    <input type="email" name="email" value="{{ old('email', $client->email ?? '') }}" class="input">
                </div>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Address</label>
                <input type="text" name="address" value="{{ old('address', $client->address ?? '') }}" class="input">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Notes</label>
                <textarea name="notes" rows="3" class="input">{{ old('notes', $client->notes ?? '') }}</textarea>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Status</label>
                <select name="status" class="input">
                    @foreach (\App\Enums\ClientStatus::cases() as $status)
                        <option value="{{ $status->value }}" @selected(old('status', isset($client) ? $client->status->value : 'Active') === $status->value)>{{ $status->value }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="btn btn-primary">{{ isset($client) ? 'Update' : 'Create' }} Client</button>
                <a href="{{ route('clients.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
