<div class="position-sticky pt-3">
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('home') }}">
                Dashboard
            </a>
        </li>
        
        @can('view tasks')
        <li class="nav-item">
            <a class="nav-link" href="{{ route('tasks.index') }}">
                Tasks
            </a>
        </li>
        @endcan

        @role('admin')
        <li class="nav-item">
            <a class="nav-link" href="{{ route('users.index') }}">
                Users
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('roles.index') }}">
                Roles & Permissions
            </a>
        </li>
        @endrole
    </ul>
</div>
