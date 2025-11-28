<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;

class PermissionHelper
{
    public static function check($permission)
    {
        $user = Auth::user();
        
        if (!$user) {
            abort(403, 'Unauthorized action.');
        }

        if (!$user->hasPermissionTo($permission) && !$user->hasRole('admin')) {
            abort(403, 'Unauthorized action.');
        }

        return true;
    }

    public static function checkRole($role)
    {
        $user = Auth::user();
        
        if (!$user) {
            abort(403, 'Unauthorized action.');
        }

        if (!$user->hasRole($role)) {
            abort(403, 'Unauthorized action.');
        }

        return true;
    }

    
    public static function checkWithOwnership($action, $resource, $model = null, $ownerField = 'user_id')
    {
        $user = Auth::user();
        
        if (!$user) {
            abort(403, 'Unauthorized action.');
        }

        if ($user->hasRole('admin')) {
            return true;
        }

        $permission = "$action $resource";
        if (!$user->hasPermissionTo($permission)) {
            abort(403, 'Unauthorized action.');
        }

        if ($model && in_array($action, ['edit', 'delete'])) {
            if ($model->$ownerField != $user->id) {
                abort(403, 'You can only ' . $action . ' your own ' . $resource . '.');
            }
        }

        return true;
    }

    
    public static function permission($action, $resource)
    {
        return "$action $resource";
    }

    /**
     * Check permission for controller actions
     * 
     * @param string $action The action (view, create, edit, delete)
     * @param string $resource The resource name (tasks, users, roles)
     * @param mixed $model Optional model instance for ownership checks
     * @param string $ownerField Field name to check ownership (default: user_id)
     */
    public static function checkPermission($action, $resource, $model = null, $ownerField = 'user_id')
    {
        $user = Auth::user();
        
        if (!$user) {
            abort(403, 'Unauthorized action.');
        }

        // Admin users bypass all permission checks
        if ($user->hasRole('admin')) {
            return true;
        }

        $permission = "$action $resource";

        // Check if user has the required permission
        if (!$user->hasPermissionTo($permission)) {
            abort(403, 'Unauthorized action.');
        }

        // For specific model instances, check ownership for edit/delete actions
        if ($model && in_array($action, ['edit', 'delete', 'view'])) {
            // Allow if user owns the resource
            if (isset($model->$ownerField) && $model->$ownerField == $user->id) {
                return true;
            }

            // For tasks, also allow if user is assigned to the task
            if ($resource === 'tasks' && isset($model->assigned_to) && $model->assigned_to == $user->id) {
                return true;
            }

            // If user doesn't own the resource and is not admin, deny access
            if (!$user->hasRole('admin')) {
                abort(403, 'You can only ' . $action . ' your own ' . $resource . '.');
            }
        }

        return true;
    }
}
