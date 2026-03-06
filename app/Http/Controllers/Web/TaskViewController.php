<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskViewController extends Controller
{
    protected $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['status', 'priority', 'search', 'due_date']);
        
        $query = Task::where('user_id', Auth::id())
            ->filter($filters)
            ->latest();

        // Handle trashed filter separately
        if ($request->has('trashed')) {
            if ($request->trashed === 'only') {
                $query->onlyTrashed();
            } elseif ($request->trashed === 'with') {
                $query->withTrashed();
            }
        }

        $tasks = $query->paginate(10);

        return view('tasks.index', compact('tasks', 'filters'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function trash()
    {
        $tasks = Task::onlyTrashed()
            ->where('user_id', Auth::id())
            ->latest('deleted_at')
            ->paginate(10);

        return view('tasks.trash', compact('tasks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'status' => 'required|in:pending,in_progress,completed',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date|after_or_equal:today',
        ]);

        $validated['user_id'] = Auth::id();
        
        Task::create($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Task created successfully.');
    }

    public function edit(Task $task)
    {
        $this->authorize('update', $task);
        
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'status' => 'required|in:pending,in_progress,completed',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Task moved to trash.');
    }

    public function restore($id)
    {
        $task = Task::onlyTrashed()->findOrFail($id);
        $this->authorize('restore', $task);
        
        $task->restore();

        return redirect()->route('tasks.trash')
            ->with('success', 'Task restored successfully.');
    }

    public function forceDelete($id)
    {
        $task = Task::onlyTrashed()->findOrFail($id);
        $this->authorize('forceDelete', $task);
        
        $task->forceDelete();

        return redirect()->route('tasks.trash')
            ->with('success', 'Task permanently deleted.');
    }
}