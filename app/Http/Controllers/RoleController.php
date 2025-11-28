<?php

namespace App\Http\Controllers;

use App\Helpers\PermissionHelper;
use App\Http\Requests\RoleRequest;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;

class RoleController extends BaseController
{
    protected $viewPath = 'roles';
    protected $routeName = 'roles';
    protected $resourceName = 'roles';
    
    protected $tableColumns = [
        ['label' => 'ID', 'data' => 'id', 'name' => 'id'],
        ['label' => 'Name', 'data' => 'name', 'name' => 'name'],
        ['label' => 'Permissions Count', 'data' => 'permissions_count', 'name' => 'permissions_count', 'orderable' => false, 'searchable' => false],
        ['label' => 'Created At', 'data' => 'created_at', 'name' => 'created_at'],
        ['label' => 'Action', 'data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
    ];

    public function index(Request $request)
    {
        $this->checkPermission('view');

        if ($request->ajax()) {
            $roles = Role::withCount('permissions');
            
            return DataTables::of($roles)
                ->addColumn('action', function ($role) {
                    return $this->getActionButtons($role);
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
        $permissions = Permission::all();
        return view($this->viewPath . '.form', compact('permissions'));
    }

    public function store(RoleRequest $request)
    {
        $this->checkPermission('create');

        $validated = $request->validated();

        $role = Role::create(['name' => $validated['name']]);

        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return redirect()->route($this->routeName . '.index')->with('success', 'Role created successfully.');
    }

    public function show(Role $role)
    {
        $this->checkPermission('view', $role);
        return view($this->viewPath . '.show', compact('role'));
    }

    public function edit(Role $role)
    {
        $this->checkPermission('edit', $role);
        $permissions = Permission::all();
        return view($this->viewPath . '.form', compact('role', 'permissions'));
    }

    public function update(RoleRequest $request, Role $role)
    {
        $this->checkPermission('edit', $role);

        $validated = $request->validated();

        $role->update(['name' => $validated['name']]);

        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return redirect()->route($this->routeName . '.index')->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role)
    {
        $this->checkPermission('delete', $role);
        
        if (in_array($role->name, ['admin', 'manager', 'user'])) {
            return redirect()->route($this->routeName . '.index')->with('error', 'Cannot delete default roles.');
        }

        $role->delete();
        return redirect()->route($this->routeName . '.index')->with('success', 'Role deleted successfully.');
    }
}
