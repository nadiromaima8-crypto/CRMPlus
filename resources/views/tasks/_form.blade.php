<div class="mx-auto max-w-2xl space-y-6">
    <div><h1 class="text-2xl font-bold">{{ isset($task) ? 'Edit Task' : 'Add Task' }}</h1></div>
    <div class="card p-6">
        <form method="POST" action="{{ isset($task) ? route('tasks.update', $task) : route('tasks.store') }}" class="space-y-4">
            @csrf @if(isset($task)) @method('PUT') @endif
            <div><label class="mb-1 block text-sm font-medium">Title</label><input name="title" value="{{ old('title', $task->title ?? '') }}" required class="input"></div>
            <div><label class="mb-1 block text-sm font-medium">Assigned To</label>
                <select name="assigned_to" class="input">
                    <option value="">— Unassigned —</option>
                    @foreach ($teamMembers as $member)
                        <option value="{{ $member }}" @selected(old('assigned_to', $task->assigned_to ?? '') === $member)>{{ $member }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <div><label class="mb-1 block text-sm font-medium">Date & Time</label><input type="datetime-local" name="date_time" value="{{ old('date_time', isset($task) ? $task->date_time->format('Y-m-d\TH:i') : '') }}" required class="input"></div>
                <div><label class="mb-1 block text-sm font-medium">Priority</label>
                    <select name="priority" class="input">
                        @foreach (\App\Enums\TaskPriority::cases() as $priority)
                            <option value="{{ $priority->value }}" @selected(old('priority', isset($task) ? $task->priority->value : 'Medium') === $priority->value)>{{ $priority->value }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div><label class="mb-1 block text-sm font-medium">Description</label><textarea name="description" rows="3" class="input">{{ old('description', $task->description ?? '') }}</textarea></div>
            @if(isset($task))
                <label class="flex items-center gap-2"><input type="checkbox" name="completed" value="1" {{ old('completed', $task->completed) ? 'checked' : '' }} class="rounded"> Completed</label>
            @endif
            <div class="flex gap-3">
                <button type="submit" class="btn btn-primary">{{ isset($task) ? 'Update' : 'Create' }} Task</button>
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
