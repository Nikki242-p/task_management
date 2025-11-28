@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Tasks</h2>
    @can('create tasks')
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">Create Task</a>
    @endcan
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered" id="dataTable">
            <thead>
                <tr>
                    @foreach($columns as $column)
                        <th>{{ $column['label'] }}</th>
                    @endforeach
                </tr>
            </thead>
        </table>
    </div>
</div>

@include('includes.delete-modal')
@endsection

@push('scripts')
@include('includes.datatable', [
    'ajaxUrl' => route('tasks.index'),
    'columns' => $columns
])
@endpush
