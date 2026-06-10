@php
    $priorityColors = [
        'Low' => 'bg-green-100 text-green-700',
        'Medium' => 'bg-amber-100 text-amber-700',
        'High' => 'bg-red-100 text-red-700',
    ];
    $filter = $filter ?? 'all';
@endphp

@extends('layouts.app')

@section('title', __('Tasks'))

@section('content')
<div class="space-y-4" x-data="{}">
    <div class="page-header flex items-center justify-between">
        <div>
            <h1>{{ __('Tasks') }}</h1>
            <p>{{ __('Keep track of your tasks') }}</p>
        </div>
        @can('create', App\Models\Task::class)
            <button type="button" @click="$dispatch('open-create-modal')" class="btn btn-primary">
                @include('partials.icon', ['name' => 'plus', 'class' => 'h-3.5 w-3.5'])
                {{ __('Add Task') }}
            </button>
        @endcan
    </div>

    <div class="grid gap-3 md:grid-cols-3">
        <a href="{{ route('tasks.index', ['filter' => 'all']) }}"
           class="card p-3 transition-colors {{ $filter === 'all' ? 'ring-2 ring-primary' : 'hover:bg-muted/30' }}">
            <p class="text-xs text-muted-foreground">{{ __('All Tasks') }}</p>
            <p class="text-lg font-bold">{{ $totalCount }}</p>
        </a>
        <a href="{{ route('tasks.index', ['filter' => 'pending']) }}"
           class="card p-3 transition-colors {{ $filter === 'pending' ? 'ring-2 ring-primary' : 'hover:bg-muted/30' }}">
            <p class="text-xs text-muted-foreground">{{ __('Pending') }}</p>
            <p class="text-lg font-bold">{{ $pendingCount }}</p>
        </a>
        <a href="{{ route('tasks.index', ['filter' => 'completed']) }}"
           class="card p-3 transition-colors {{ $filter === 'completed' ? 'ring-2 ring-primary' : 'hover:bg-muted/30' }}">
            <p class="text-xs text-muted-foreground">{{ __('Completed') }}</p>
            <p class="text-lg font-bold">{{ $completedCount }}</p>
        </a>
    </div>

    <div class="card overflow-hidden">
        <div class="divide-y divide-border">
            @forelse ($tasks as $task)
                <div class="flex items-center justify-between gap-3 px-4 py-3 transition-colors hover:bg-muted/30 {{ $task->completed ? 'opacity-60' : '' }}">
                    <div class="flex min-w-0 flex-1 items-center gap-3">
                        @if (auth()->user()->can('update', $task))
                            <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-muted-foreground/40 {{ $task->completed ? 'border-green-500 bg-green-500' : 'hover:border-primary' }}" aria-label="{{ __('Toggle complete') }}">
                                    @if ($task->completed)
                                        <svg class="h-3 w-3 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                                    @endif
                                </button>
                            </form>
                        @else
                            <div class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-muted-foreground/40 {{ $task->completed ? 'border-green-500 bg-green-500' : '' }}">
                                @if ($task->completed)
                                    <svg class="h-3 w-3 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                                @endif
                            </div>
                        @endif
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium {{ $task->completed ? 'line-through' : '' }}">{{ $task->title }}</p>
                            <div class="flex flex-wrap items-center gap-1.5 text-xs text-muted-foreground">
                                <span>{{ $task->assigned_to ? __($task->assigned_to) : __('Unassigned') }}</span>
                                <span>•</span>
                                <span>{{ $task->date_time->format('M d, Y') }}</span>
                                <span>•</span>
                                <span>{{ $task->date_time->format('H:i') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex shrink-0 items-center gap-2">
                        <span class="badge {{ $priorityColors[$task->priority->value] ?? '' }}">{{ __($task->priority->value) }}</span>
                        @include('partials.row-actions', [
                            'viewUrl' => route('tasks.show', $task),
                            'editUrl' => auth()->user()->can('update', $task) ? route('tasks.update', $task) : null,
                            'deleteUrl' => auth()->user()->can('delete', $task) ? route('tasks.destroy', $task) : null,
                            'deleteTitle' => 'Delete Task',
                            'deleteMessage' => 'Are you sure you want to delete this task? This action cannot be undone.',
                            'editFields' => [
                                'title' => $task->title,
                                'assigned_to' => $task->assigned_to ?? '',
                                'date_time' => $task->date_time->format('Y-m-d\TH:i'),
                                'priority' => $task->priority->value,
                                'description' => $task->description ?? '',
                                'completed' => (bool)$task->completed,
                            ],
                            'viewFields' => [
                                'title' => $task->title,
                                'assigned_to' => $task->assigned_to ? __($task->assigned_to) : '—',
                                'assigned_to_raw' => $task->assigned_to ?? '',
                                'priority' => $task->priority->value,
                                'date_time' => $task->date_time->format('M d, Y H:i'),
                                'date_time_raw' => $task->date_time->format('Y-m-d\TH:i'),
                                'status' => $task->completed ? __('Completed') : __('Pending'),
                                'completed' => (bool)$task->completed,
                                'description' => $task->description ?? '',
                                'edit_url' => auth()->user()->can('update', $task) ? route('tasks.update', $task) : null,
                            ],
                            'resourceId' => $task->id,
                        ])
                    </div>
                </div>
            @empty
                <div class="px-4 py-10 text-center text-sm text-muted-foreground">{{ __('No tasks found') }}</div>
            @endforelse
        </div>
        @if ($tasks->hasPages())
            <div class="border-t border-border px-4 py-3">{{ $tasks->links() }}</div>
        @endif
    </div>
</div>

<!-- Create Task Modal -->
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
            <h2 class="text-sm font-semibold text-foreground">{{ __('Add Task') }}</h2>
            <button type="button" @click="open = false" class="rounded-md p-1 text-muted-foreground hover:bg-muted" aria-label="{{ __('Close') }}">
                @include('partials.icon', ['name' => 'x', 'class' => 'h-4 w-4'])
            </button>
        </div>
        <form method="POST" action="{{ route('tasks.store') }}" class="p-4 space-y-4">
            @csrf
            <div>
                <label class="mb-1 block text-sm font-medium">{{ __('Title') }}</label>
                <input type="text" name="title" value="{{ old('title') }}" required class="input">
                @error('title') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">{{ __('Assigned To') }}</label>
                <select name="assigned_to" class="input">
                    <option value="">— {{ __('Unassigned') }} —</option>
                    @foreach ($teamMembers as $member)
                        <option value="{{ $member }}" @selected(old('assigned_to') === $member)>{{ __($member) }}</option>
                    @endforeach
                </select>
                @error('assigned_to') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Date & Time') }}</label>
                    <input type="datetime-local" name="date_time" value="{{ old('date_time') }}" required class="input">
                    @error('date_time') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Priority') }}</label>
                    <select name="priority" class="input">
                        @foreach (\App\Enums\TaskPriority::cases() as $priority)
                            <option value="{{ $priority->value }}" @selected(old('priority', 'Medium') === $priority->value)>{{ __($priority->value) }}</option>
                        @endforeach
                    </select>
                    @error('priority') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">{{ __('Description') }}</label>
                <textarea name="description" rows="3" class="input">{{ old('description') }}</textarea>
                @error('description') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>
            <div class="flex justify-end gap-2 border-t border-border pt-3">
                <button type="button" @click="open = false" class="btn btn-secondary">{{ __('Cancel') }}</button>
                <button type="submit" class="btn btn-primary">{{ __('Create') }}</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Task Modal -->
<div
    x-data="{
        open: @json($errors->any() && old('_method') === 'PUT'),
        action: '{{ old('_method') === 'PUT' ? route('tasks.update', old('id', 0)) : '' }}',
        fields: {
            title: @js(old('title', '')),
            assigned_to: @js(old('assigned_to', '')),
            date_time: @js(old('date_time', '')),
            priority: @js(old('priority', 'Medium')),
            description: @js(old('description', '')),
            completed: @json(old('completed') ? true : false)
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
            <h2 class="text-sm font-semibold text-foreground">{{ __('Edit Task') }}</h2>
            <button type="button" @click="open = false" class="rounded-md p-1 text-muted-foreground hover:bg-muted" aria-label="{{ __('Close') }}">
                @include('partials.icon', ['name' => 'x', 'class' => 'h-4 w-4'])
            </button>
        </div>
        <form method="POST" x-bind:action="action" class="p-4 space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" x-bind:value="id">
            <div>
                <label class="mb-1 block text-sm font-medium">{{ __('Title') }}</label>
                <input type="text" name="title" x-model="fields.title" required class="input">
                @error('title') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">{{ __('Assigned To') }}</label>
                <select name="assigned_to" x-model="fields.assigned_to" class="input">
                    <option value="">— {{ __('Unassigned') }} —</option>
                    @foreach ($teamMembers as $member)
                        <option value="{{ $member }}">{{ __($member) }}</option>
                    @endforeach
                </select>
                @error('assigned_to') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Date & Time') }}</label>
                    <input type="datetime-local" name="date_time" x-model="fields.date_time" required class="input">
                    @error('date_time') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Priority') }}</label>
                    <select name="priority" x-model="fields.priority" class="input">
                        @foreach (\App\Enums\TaskPriority::cases() as $priority)
                            <option value="{{ $priority->value }}">{{ __($priority->value) }}</option>
                        @endforeach
                    </select>
                    @error('priority') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">{{ __('Description') }}</label>
                <textarea name="description" rows="3" x-model="fields.description" class="input"></textarea>
                @error('description') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="completed" value="1" x-model="fields.completed" class="rounded">
                    <span>{{ __('Completed') }}</span>
                </label>
                @error('completed') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>
            <div class="flex justify-end gap-2 border-t border-border pt-3">
                <button type="button" @click="open = false" class="btn btn-secondary">{{ __('Cancel') }}</button>
                <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
            </div>
        </form>
    </div>
</div>

<!-- View Task Modal -->
<div
    x-data="{
        open: false,
        fields: {
            title: '',
            assigned_to: '',
            assigned_to_raw: '',
            priority: '',
            date_time: '',
            date_time_raw: '',
            status: '',
            completed: false,
            description: '',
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
                <h2 class="text-sm font-semibold text-foreground" x-text="fields.title"></h2>
                <p class="text-xs text-muted-foreground">{{ __('Task details') }}</p>
            </div>
            <div class="flex items-center gap-2">
                <template x-if="fields.edit_url">
                    <button type="button" @click="open = false; $dispatch('open-edit-modal', { action: fields.edit_url, fields: { title: fields.title, assigned_to: fields.assigned_to_raw, date_time: fields.date_time_raw, priority: fields.priority, description: fields.description, completed: fields.completed }, id: id })" class="btn btn-primary btn-xs py-1 px-2 text-xs">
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
                <p class="text-xs text-muted-foreground">{{ __('Assigned To') }}</p>
                <p class="font-medium" x-text="fields.assigned_to"></p>
            </div>
            <div>
                <p class="text-xs text-muted-foreground">{{ __('Priority') }}</p>
                <span class="inline-block rounded px-2 py-0.5 text-xs font-semibold mt-1"
                      x-bind:class="fields.priority === 'High' ? 'bg-red-100 text-red-700' : (fields.priority === 'Medium' ? 'bg-amber-100 text-amber-700' : 'bg-green-100 text-green-700')"
                      x-text="fields.priority"></span>
            </div>
            <div>
                <p class="text-xs text-muted-foreground">{{ __('Date & Time') }}</p>
                <p class="font-medium" x-text="fields.date_time"></p>
            </div>
            <div>
                <p class="text-xs text-muted-foreground">{{ __('Status') }}</p>
                <span class="inline-block rounded px-2 py-0.5 text-xs font-semibold mt-1"
                      x-bind:class="fields.completed ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700'"
                      x-text="fields.status"></span>
            </div>
            <template x-if="fields.description">
                <div class="col-span-2">
                    <p class="text-xs text-muted-foreground">{{ __('Description') }}</p>
                    <p class="font-medium mt-1 whitespace-pre-wrap" x-text="fields.description"></p>
                </div>
            </template>
        </div>
        
        <div class="flex justify-end gap-2 border-t border-border p-4 bg-muted/10">
            <button type="button" @click="open = false" class="btn btn-secondary text-sm">{{ __('Close') }}</button>
        </div>
    </div>
</div>
@endsection
