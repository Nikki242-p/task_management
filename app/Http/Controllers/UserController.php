<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Helpers\PermissionHelper;
use App\Http\Requests\UserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class UserController extends BaseController
{
    protected $viewPath = 'users';
    protected $routeName = 'users';
    protected $resourceName = 'users';
    
    protected $tableColumns = [
        ['label' => 'ID', 'data' => 'id', 'name' => 'id'],
        ['label' => 'Name', 'data' => 'name', 'name' => 'name'],
        ['label' => 'Email', 'data' => 'email', 'name' => 'email'],
        ['label' => 'Roles', 'data' => 'roles', 'name' => 'roles', 'orderable' => false, 'searchable' => false],
        ['label' => 'Created At', 'data' => 'created_at', 'name' => 'created_at'],
        ['label' => 'Action', 'data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
    ];

    public function index(Request $request)
    {
        $this->checkPermission('view');

        if ($request->ajax()) {
            $users = User::with('roles');
            
            return DataTables::of($users)
                ->addColumn('action', function ($user) {
                    return $this->getActionButtons($user);
                })
                ->addColumn('roles', function ($user) {
                    return $user->roles->pluck('name')->implode(', ');
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $columns = $this->tableColumns;
        return view($this->viewPath . '.index', compact('columns'));
    }

    public function create()
    {
        $this->checkPermission('create');
        $roles = Role::all();
        return view($this->viewPath . '.form', compact('roles'));
    }

    public function store(UserRequest $request)
    {
        $this->checkPermission('create');

        $validated = $request->validated();

        $validated['password'] = Hash::make($validated['password']);
        $user = User::create($validated);

        if ($request->has('roles')) {
            $user->syncRoles($request->roles);
        }

        return redirect()->route($this->routeName . '.index')->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        $this->checkPermission('view', $user);
        return view($this->viewPath . '.show', compact('user'));
    }

    public function edit(User $user)
    {
        $this->checkPermission('edit', $user);
        $roles = Role::all();
        return view($this->viewPath . '.form', compact('user', 'roles'));
    }

    public function update(UserRequest $request, User $user)
    {
        $this->checkPermission('edit', $user);

        $validated = $request->validated();

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        if ($request->has('roles')) {
            $user->syncRoles($request->roles);
        }

        return redirect()->route($this->routeName . '.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $this->checkPermission('delete', $user);
        
        if ($user->id === auth()->id()) {
            return redirect()->route($this->routeName . '.index')->with('error', 'You cannot delete yourself.');
        }

        $user->delete();
        return redirect()->route($this->routeName . '.index')->with('success', 'User deleted successfully.');
    }
}
