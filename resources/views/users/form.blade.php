@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>{{ isset($user) ? 'Edit User' : 'Create User' }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ isset($user) ? route('users.update', $user->id) : route('users.store') }}" method="POST">
                    @csrf
                    @if(isset($user))
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $user->name ?? '') }}" required>
                        @include('includes.validation-error', ['field' => 'name'])
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email', $user->email ?? '') }}" required>
                        @include('includes.validation-error', ['field' => 'email'])
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">
                            Password {{ isset($user) ? '' : '<span class="text-danger">*</span>' }}
                        </label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               id="password" name="password" {{ isset($user) ? '' : 'required' }}>
                        @if(isset($user))
                            <small class="text-muted">Leave blank to keep current password</small>
                        @endif
                        @include('includes.validation-error', ['field' => 'password'])
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" 
                               id="password_confirmation" name="password_confirmation">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Roles</label>
                        @foreach($roles as $role)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="roles[]" 
                                   value="{{ $role->name }}" id="role_{{ $role->id }}"
                                   {{ isset($user) && $user->hasRole($role->name) ? 'checked' : '' }}>
                            <label class="form-check-label" for="role_{{ $role->id }}">
                                {{ ucfirst($role->name) }}
                            </label>
                        </div>
                        @endforeach
                        @include('includes.validation-error', ['field' => 'roles'])
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            {{ isset($user) ? 'Update' : 'Create' }} User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
