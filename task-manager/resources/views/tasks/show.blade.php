@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-primary">Task Details</h5>
                <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-outline-secondary">Back to Tasks</a>
            </div>
            <div class="card-body p-4">
                <div class="mb-4">
                    <h2 class="h4 mb-2">{{ $task->title }}</h2>
                    <span class="badge {{ $task->status === 'completed' ? 'bg-success' : 'bg-warning text-dark' }}">
                        {{ ucfirst($task->status) }}
                    </span>
                    <span class="text-muted small ms-2">
                        Created on {{ $task->created_at->format('F d, Y \a\t h:i A') }}
                    </span>
                </div>

                <div class="bg-light p-3 rounded mb-4">
                    <h6 class="fw-bold mb-2">Description</h6>
                    @if($task->description)
                        <p class="mb-0 text-dark" style="white-space: pre-wrap;">{{ $task->description }}</p>
                    @else
                        <p class="mb-0 text-muted fst-italic">No description provided.</p>
                    @endif
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-outline-primary px-4">Edit Task</a>
                    
                    <form action="{{ route('tasks.status', $task) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn {{ $task->status === 'completed' ? 'btn-outline-secondary' : 'btn-success' }}">
                            Mark as {{ $task->status === 'completed' ? 'Pending' : 'Completed' }}
                        </button>
                    </form>

                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this task?');" class="ms-auto">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">Delete</button>
                    </form>
                </div>
            </div>
            <div class="card-footer bg-light text-muted small py-2">
                Last updated: {{ $task->updated_at->diffForHumans() }}
            </div>
        </div>
    </div>
</div>
@endsection
