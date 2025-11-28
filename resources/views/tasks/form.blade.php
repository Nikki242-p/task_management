@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>{{ isset($task) ? 'Edit Task' : 'Create Task' }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ isset($task) ? route('tasks.update', $task->id) : route('tasks.store') }}" 
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($task))
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title', $task->title ?? '') }}" required>
                        @include('includes.validation-error', ['field' => 'title'])
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="4">{{ old('description', $task->description ?? '') }}</textarea>
                        @include('includes.validation-error', ['field' => 'description'])
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="priority" class="form-label">Priority <span class="text-danger">*</span></label>
                            <select class="form-select @error('priority') is-invalid @enderror" 
                                    id="priority" name="priority" required>
                                @foreach($priorities as $key => $value)
                                    <option value="{{ $key }}" {{ old('priority', $task->priority ?? 'medium') == $key ? 'selected' : '' }}>
                                        {{ $value }}
                                    </option>
                                @endforeach
                            </select>
                            @include('includes.validation-error', ['field' => 'priority'])
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" name="status" required>
                                @foreach($statuses as $key => $value)
                                    <option value="{{ $key }}" {{ old('status', $task->status ?? 'pending') == $key ? 'selected' : '' }}>
                                        {{ $value }}
                                    </option>
                                @endforeach
                            </select>
                            @include('includes.validation-error', ['field' => 'status'])
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="deadline" class="form-label">Deadline</label>
                            <input type="date" class="form-control @error('deadline') is-invalid @enderror" 
                                   id="deadline" name="deadline" 
                                   value="{{ old('deadline', isset($task) && $task->deadline ? $task->deadline->format('Y-m-d') : '') }}">
                            @include('includes.validation-error', ['field' => 'deadline'])
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="assigned_to" class="form-label">Assign To</label>
                        <select class="form-select @error('assigned_to') is-invalid @enderror" 
                                id="assigned_to" name="assigned_to">
                            <option value="">Unassigned</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" 
                                    {{ old('assigned_to', $task->assigned_to ?? '') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                        @include('includes.validation-error', ['field' => 'assigned_to'])
                    </div>

                    <div class="mb-3">
                        <label for="documents" class="form-label">Upload Documents</label>
                        <input type="file" class="form-control @error('documents.*') is-invalid @enderror" 
                               id="documents" name="documents[]" multiple>
                        <small class="text-muted">Max file size: 10MB</small>
                        @include('includes.validation-error', ['field' => 'documents.*'])
                    </div>

                    @if(isset($task) && $task->documents->count() > 0)
                    <div class="mb-3">
                        <label class="form-label">Existing Documents</label>
                        <ul class="list-group">
                            @foreach($task->documents as $document)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <a href="{{ asset('storage/' . $document->file_path) }}" target="_blank">
                                    {{ $document->file_name }}
                                </a>
                                <form action="{{ route('tasks.documents.delete', $document->id) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Delete this document?')">Delete</button>
                                </form>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            {{ isset($task) ? 'Update' : 'Create' }} Task
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
