@extends('layouts.app')

@section('title', isset($note) ? 'Edit Note' : 'Add Note')

@section('content')
<div class="mx-auto max-w-2xl space-y-6">
    <div>
        <h1 class="text-2xl font-bold">{{ isset($note) ? 'Edit Note' : 'Add Note' }}</h1>
    </div>
    <div class="card p-6">
        <form method="POST" action="{{ isset($note) ? route('notes.update', $note) : route('notes.store') }}" class="space-y-4">
            @csrf
            @if (isset($note)) @method('PUT') @endif
            <div>
                <label class="mb-1 block text-sm font-medium">Title</label>
                <input type="text" name="title" value="{{ old('title', $note->title ?? '') }}" required class="input">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Content</label>
                <textarea name="content" rows="5" required class="input">{{ old('content', $note->content ?? '') }}</textarea>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">Client (optional)</label>
                    <select name="client_id" class="input">
                        <option value="">— None —</option>
                        @foreach ($clients as $client)
                            <option value="{{ $client->id }}" @selected(old('client_id', $note->client_id ?? '') == $client->id)>{{ $client->fullName() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Deal / Project (optional)</label>
                    <select name="deal_id" class="input">
                        <option value="">— None —</option>
                        @foreach ($deals as $deal)
                            <option value="{{ $deal->id }}" @selected(old('deal_id', $note->deal_id ?? '') == $deal->id)>{{ $deal->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="btn btn-primary">{{ isset($note) ? 'Update' : 'Create' }} Note</button>
                <a href="{{ route('notes.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
