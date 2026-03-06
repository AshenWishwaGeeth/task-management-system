<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\TaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Services\TaskService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    use ApiResponse;

    protected $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['status', 'priority', 'search', 'due_date', 'trashed', 'per_page']);
        
        $tasks = $this->taskService->getUserTasks(Auth::id(), $filters);

        return $this->successResponse([
            'tasks' => TaskResource::collection($tasks),
            'pagination' => [
                'total' => $tasks->total(),
                'per_page' => $tasks->perPage(),
                'current_page' => $tasks->currentPage(),
                'last_page' => $tasks->lastPage(),
                'from' => $tasks->firstItem(),
                'to' => $tasks->lastItem(),
            ]
        ], 'Tasks retrieved successfully');
    }

    public function store(TaskRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();

        $task = $this->taskService->createTask($data);

        return $this->successResponse(
            new TaskResource($task),
            'Task created successfully',
            201
        );
    }

    public function show(Task $task)
    {
        $this->authorize('view', $task);

        return $this->successResponse(
            new TaskResource($task),
            'Task retrieved successfully'
        );
    }

    public function update(TaskRequest $request, Task $task)
    {
        $this->authorize('update', $task);

        $task = $this->taskService->updateTask($task, $request->validated());

        return $this->successResponse(
            new TaskResource($task),
            'Task updated successfully'
        );
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);

        $this->taskService->deleteTask($task);

        return $this->successResponse(null, 'Task deleted successfully');
    }

    public function restore($id)
    {
        $task = Task::withTrashed()->findOrFail($id);
        $this->authorize('restore', $task);

        $this->taskService->restoreTask($id);

        return $this->successResponse(null, 'Task restored successfully');
    }

    public function forceDelete($id)
    {
        $task = Task::withTrashed()->findOrFail($id);
        $this->authorize('forceDelete', $task);

        $this->taskService->forceDeleteTask($id);

        return $this->successResponse(null, 'Task permanently deleted');
    }
}