@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h3 text-gray-800 mb-0">My Tasks</h2>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-lg"></i> + Create New Task
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3">Title</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Created At</th>
                        <th class="px-4 py-3 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                        <tr>
                            <td class="px-4 py-3">
                                <a href="{{ route('tasks.show', $task) }}" class="text-decoration-none fw-semibold text-dark">
                                    {{ $task->title }}
                                </a>
                            </td>
                            <td class="px-4 py-3">
                                <span class="badge {{ $task->status === 'completed' ? 'bg-success' : 'bg-warning text-dark' }}">
                                    {{ ucfirst($task->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-muted">
                                {{ $task->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-4 py-3 text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <form action="{{ route('tasks.status', $task) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $task->status === 'completed' ? 'btn-outline-secondary' : 'btn-outline-success' }} btn-action" title="Mark as {{ $task->status === 'completed' ? 'Pending' : 'Completed' }}">
                                            {{ $task->status === 'completed' ? 'Set Pending' : 'Set Completed' }}
                                        </button>
                                    </form>
                                    
                                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary btn-action">Edit</a>
                                    
                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this task?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger btn-action">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">
                                <div class="mb-3 fs-1 text-muted">📋</div>
                                <h5>No tasks found</h5>
                                <p>Get started by creating your first task.</p>
                                <a href="{{ route('tasks.create') }}" class="btn btn-outline-primary mt-2">Create Task</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
