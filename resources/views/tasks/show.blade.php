@extends('layouts.app')
@section('title', $task->title)
@section('content')
<div class="mx-auto max-w-2xl space-y-6">
    <h1 class="text-2xl font-bold">{{ $task->title }}</h1>
    <div class="card p-6 grid gap-4 md:grid-cols-2">
        <div><p class="text-sm text-muted-foreground">{{ __('Assigned To') }}</p><p>{{ $task->assigned_to ? __($task->assigned_to) : '—' }}</p></div>
        <div><p class="text-sm text-muted-foreground">{{ __('Priority') }}</p><p>{{ __($task->priority->value) }}</p></div>
        <div><p class="text-sm text-muted-foreground">{{ __('Date & Time') }}</p><p>{{ $task->date_time->format('M d, Y H:i') }}</p></div>
        <div><p class="text-sm text-muted-foreground">{{ __('Status') }}</p><p>{{ $task->completed ? __('Completed') : __('Pending') }}</p></div>
        @if($task->description)<div class="md:col-span-2"><p class="text-sm text-muted-foreground">{{ __('Description') }}</p><p>{{ $task->description }}</p></div>@endif
    </div>
    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
</div>
@endsection
