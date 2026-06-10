<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    private const TEAM_MEMBERS = [
        'Alice Cooper',
        'Bob Wilson',
        'Carol Davis',
        'Dan Miller',
        'Eva Martinez',
    ];

    public function index(Request $request): View
    {
        $query = Task::query();
        $filter = $request->get('filter', 'all');

        if ($filter === 'pending') {
            $query->where('completed', false);
        } elseif ($filter === 'completed') {
            $query->where('completed', true);
        }

        if ($search = $request->get('search')) {
            $query->where('title', 'like', '%'.$search.'%');
        }

        $tasks = $query->orderBy('date_time')->paginate(10)->withQueryString();

        $totalCount = Task::count();
        $pendingCount = Task::where('completed', false)->count();
        $completedCount = $totalCount - $pendingCount;

        $teamMembers = self::TEAM_MEMBERS;

        return view('tasks.index', compact('tasks', 'filter', 'search', 'totalCount', 'pendingCount', 'completedCount', 'teamMembers'));
    }

    public function create(): View
    {
        $this->authorize('create', Task::class);

        return view('tasks.create', ['teamMembers' => self::TEAM_MEMBERS]);
    }

    public function store(TaskRequest $request): RedirectResponse
    {
        $this->authorize('create', Task::class);
        auth()->user()->tasks()->create($request->validated());

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    public function show(Task $task): View
    {
        $this->authorize('view', $task);

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task): View
    {
        $this->authorize('update', $task);

        return view('tasks.edit', [
            'task' => $task,
            'teamMembers' => self::TEAM_MEMBERS,
        ]);
    }

    public function update(TaskRequest $request, Task $task): RedirectResponse
    {
        $this->authorize('update', $task);
        $task->update($request->validated());

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $this->authorize('delete', $task);
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
    }

    public function toggle(Task $task): RedirectResponse
    {
        $this->authorize('update', $task);
        $task->update(['completed' => ! $task->completed]);

        return back()->with('success', 'Task status updated.');
    }
}
