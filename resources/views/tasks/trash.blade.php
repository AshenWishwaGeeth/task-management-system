<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trash Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('tasks.index') }}">
                <i class="bi bi-check2-square"></i> Task Manager
            </a>
        </div>
    </nav>

    <div class="container mt-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-trash3-fill text-danger"></i> All Trash Details</h2>
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Dashboard
            </a>
        </div>

        <div class="row">
            @forelse($tasks as $task)
                <div class="col-md-6 mb-3">
                    <div class="card border-secondary bg-light">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title text-muted mb-0">{{ $task->title }}</h5>
                                <span class="badge bg-secondary">Deleted</span>
                            </div>

                            <p class="card-text mb-3">{{ $task->description ?: 'No description' }}</p>

                            <div class="small text-muted mb-3">
                                <div><strong>Status:</strong> {{ str_replace('_', ' ', ucfirst($task->status)) }}</div>
                                <div><strong>Priority:</strong> {{ ucfirst($task->priority) }}</div>
                                <div><strong>Due Date:</strong> {{ $task->due_date ? $task->due_date->format('M d, Y') : 'No due date' }}</div>
                                <div><strong>Created At:</strong> {{ optional($task->created_at)->format('M d, Y h:i A') }}</div>
                                <div><strong>Deleted At:</strong> {{ optional($task->deleted_at)->format('M d, Y h:i A') }}</div>
                            </div>

                            <div class="d-flex gap-2">
                                <form action="{{ route('tasks.restore', $task->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="bi bi-arrow-counterclockwise"></i> Restore
                                    </button>
                                </form>
                                <form action="{{ route('tasks.force-delete', $task->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Permanently delete this task?')">
                                        <i class="bi bi-trash"></i> Delete Permanently
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col">
                    <div class="alert alert-info">Trash is empty.</div>
                </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center">
            {{ $tasks->links() }}
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
