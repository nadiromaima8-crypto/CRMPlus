<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CalendarController extends Controller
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
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);

        $start = now()->setDate($year, $month, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $tasks = Task::query()
            ->whereBetween('date_time', [$start, $end])
            ->orderBy('date_time')
            ->get()
            ->groupBy(fn ($task) => $task->date_time->format('Y-m-d'));

        return view('calendar.index', [
            'currentMonth' => $start,
            'tasks' => $tasks,
            'teamMembers' => self::TEAM_MEMBERS,
        ]);
    }

    public function store(TaskRequest $request): RedirectResponse
    {
        $this->authorize('create', Task::class);
        auth()->user()->tasks()->create($request->validated());

        return back()->with('success', 'Task created successfully.');
    }
}
