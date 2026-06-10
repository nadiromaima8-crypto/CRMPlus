@extends('layouts.app')

@section('title', 'Compose Email')

@section('content')
<div class="mx-auto max-w-2xl space-y-6">
    <div>
        <h1 class="text-2xl font-bold">Compose Email</h1>
        <p class="text-muted-foreground">Send an email to a client directly from CRMPlus</p>
    </div>

    <div class="card p-6">
        <form method="POST" action="{{ route('communications.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="mb-1 block text-sm font-medium">Client</label>
                <select name="client_id" required class="input">
                    <option value="">— Select client —</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" @selected(old('client_id', $selectedClientId) == $client->id)>
                            {{ $client->fullName() }} ({{ $client->email ?: 'no email' }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Subject</label>
                <input type="text" name="subject" value="{{ old('subject') }}" required class="input">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Message</label>
                <textarea name="body" rows="8" required class="input">{{ old('body') }}</textarea>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="btn btn-primary">
                    @include('partials.icon', ['name' => 'mail', 'class' => 'h-3.5 w-3.5'])
                    Send Email
                </button>
                <a href="{{ route('communications.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
