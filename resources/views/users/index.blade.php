@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Users</h2>
    @can('create users')
    <a href="{{ route('users.create') }}" class="btn btn-primary">Create User</a>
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
    'ajaxUrl' => route('users.index'),
    'columns' => $columns
])
@endpush
