@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Roles & Permissions</h2>
    <a href="{{ route('roles.create') }}" class="btn btn-primary">Create Role</a>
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
    'ajaxUrl' => route('roles.index'),
    'columns' => $columns
])
@endpush
