@extends('layouts.app')
@section('title', __('Calendar'))
@section('content')
@php
    $startOfMonth = $currentMonth->copy()->startOfMonth();
    $endOfMonth = $currentMonth->copy()->endOfMonth();
    $startDay = $startOfMonth->dayOfWeek;
    $daysInMonth = $endOfMonth->day;
    $prev = $currentMonth->copy()->subMonth();
    $next = $currentMonth->copy()->addMonth();
@endphp
<div class="space-y-6" x-data="{ showModal: @json($errors->any()), selectedDate: '{{ old('date_time') ? substr(old('date_time'), 0, 10) : '' }}' }">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold">{{ __('Calendar') }}</h1>
            <p class="text-muted-foreground">{{ __($currentMonth->format('F')) }} {{ $currentMonth->format('Y') }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('calendar.index', ['month' => $prev->month, 'year' => $prev->year]) }}" class="btn btn-secondary">{{ __('Previous') }}</a>
            <a href="{{ route('calendar.index', ['month' => $next->month, 'year' => $next->year]) }}" class="btn btn-secondary">{{ __('Next') }}</a>
        </div>
    </div>

    <div class="card p-4">
        <div class="mb-2 grid grid-cols-7 gap-2 text-center text-sm font-medium text-muted-foreground">
            @foreach (['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $day)<div>{{ __($day) }}</div>@endforeach
        </div>
        <div class="grid grid-cols-7 gap-2">
            @for ($i = 0; $i < $startDay; $i++)<div class="min-h-24 rounded-lg bg-muted/20"></div>@endfor
            @for ($day = 1; $day <= $daysInMonth; $day++)
                @php $dateKey = $currentMonth->format('Y-m-').str_pad($day, 2, '0', STR_PAD_LEFT); $dayTasks = $tasks->get($dateKey, collect()); @endphp
                <button type="button"
                        @if (auth()->user()->can('create', App\Models\Task::class))
                            @click="showModal = true; selectedDate = '{{ $dateKey }}'"
                        @endif
                        class="min-h-24 rounded-lg border border-border/50 p-2 text-left {{ auth()->user()->can('create', App\Models\Task::class) ? 'hover:bg-muted/30' : '' }}">
                    <span class="text-sm font-medium">{{ $day }}</span>
                    <div class="mt-1 space-y-1">
                        @foreach ($dayTasks->take(2) as $task)
                            <div class="truncate rounded bg-primary/10 px-1 text-xs">{{ $task->title }}</div>
                        @endforeach
                        @if ($dayTasks->count() > 2)<div class="text-xs text-muted-foreground">+{{ $dayTasks->count() - 2 }} {{ __('more') }}</div>@endif
                    </div>
                </button>
            @endfor
        </div>
    </div>

    @can('create', App\Models\Task::class)
    <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
        <div @click.outside="showModal = false" class="card w-full max-w-md p-6">
            <h2 class="mb-4 text-lg font-semibold">{{ __('Create Task') }}</h2>
            <form method="POST" action="{{ route('calendar.tasks.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="date_time" :value="selectedDate + 'T09:00'">
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Title') }}</label>
                    <input name="title" value="{{ old('title') }}" required class="input">
                    @error('title') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Assigned To') }}</label>
                    <select name="assigned_to" class="input">
                        <option value="">—</option>
                        @foreach($teamMembers as $m)
                            <option value="{{ $m }}" @selected(old('assigned_to') === $m)>{{ __($m) }}</option>
                        @endforeach
                    </select>
                    @error('assigned_to') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Priority') }}</label>
                    <select name="priority" class="input">
                        @foreach(\App\Enums\TaskPriority::cases() as $p)
                            <option value="{{ $p->value }}" @selected(old('priority', 'Medium') === $p->value)>{{ __($p->value) }}</option>
                        @endforeach
                    </select>
                    @error('priority') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Description') }}</label>
                    <textarea name="description" class="input" rows="2">{{ old('description') }}</textarea>
                    @error('description') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="btn btn-primary">{{ __('Create') }}</button>
                    <button type="button" @click="showModal = false" class="btn btn-secondary">{{ __('Cancel') }}</button>
                </div>
            </form>
        </div>
    </div>
    @endcan
</div>
@endsection
