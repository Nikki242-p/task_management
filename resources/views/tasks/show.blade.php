@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Task Details</h4>
                <div>
                    @can('edit tasks')
                    <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-primary">Edit</a>
                    @endcan
                    <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-secondary">Back</a>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Title:</strong>
                    <p>{{ $task->title }}</p>
                </div>

                <div class="mb-3">
                    <strong>Description:</strong>
                    <p>{{ $task->description ?? 'N/A' }}</p>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong>Priority:</strong>
                        <p><span class="badge bg-{{ $task->priority == 'high' ? 'danger' : ($task->priority == 'medium' ? 'warning' : 'info') }}">
                            {{ ucfirst($task->priority) }}
                        </span></p>
                    </div>
                    <div class="col-md-4">
                        <strong>Status:</strong>
                        <p><span class="badge bg-{{ $task->status == 'completed' ? 'success' : ($task->status == 'in_progress' ? 'primary' : 'secondary') }}">
                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </span></p>
                    </div>
                    <div class="col-md-4">
                        <strong>Deadline:</strong>
                        <p>{{ $task->deadline ? $task->deadline->format('M d, Y') : 'N/A' }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Created By:</strong>
                        <p>{{ $task->user->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Assigned To:</strong>
                        <p>{{ $task->assignedUser->name ?? 'Unassigned' }}</p>
                    </div>
                </div>

                @if($task->documents->count() > 0)
                <div class="mb-3">
                    <strong>Documents:</strong>
                    <ul class="list-group mt-2">
                        @foreach($task->documents as $document)
                        <li class="list-group-item">
                            <a href="{{ asset('storage/' . $document->file_path) }}" target="_blank">
                                {{ $document->file_name }}
                            </a>
                            <small class="text-muted">({{ number_format($document->file_size / 1024, 2) }} KB)</small>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="text-muted small">
                    <p>Created: {{ $task->created_at->format('M d, Y H:i') }}</p>
                    <p>Updated: {{ $task->updated_at->format('M d, Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
