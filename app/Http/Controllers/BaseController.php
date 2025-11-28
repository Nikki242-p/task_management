<?php

namespace App\Http\Controllers;

use App\Helpers\PermissionHelper;

class BaseController extends Controller
{
    protected $viewPath;
    protected $routeName;
    protected $resourceName;

    /**
     * Check permission for the given action
     */
    protected function checkPermission($action, $model = null)
    {
        PermissionHelper::checkPermission($action, $this->resourceName, $model);
    }

    /**
     * Get action buttons for DataTable
     */
    protected function getActionButtons($model)
    {
        $buttons = '';
        $id = $model->id;
        $routeName = $this->routeName;

        // View button
        if (auth()->user()->can('view ' . $this->resourceName)) {
            $buttons .= '<a href="' . route($routeName . '.show', $id) . '" class="btn btn-sm btn-info me-1">View</a>';
        }

        // Edit button - check permission or ownership
        $canEdit = auth()->user()->can('edit ' . $this->resourceName) || 
                   (isset($model->user_id) && auth()->user()->id == $model->user_id) ||
                   (isset($model->assigned_to) && auth()->user()->id == $model->assigned_to);
        
        if ($canEdit) {
            $buttons .= '<a href="' . route($routeName . '.edit', $id) . '" class="btn btn-sm btn-warning me-1">Edit</a>';
        }

        // Delete button - check permission or ownership
        $canDelete = auth()->user()->can('delete ' . $this->resourceName) || 
                     (isset($model->user_id) && auth()->user()->id == $model->user_id);
        
        if ($canDelete) {
            $buttons .= '<button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(\'' . route($routeName . '.destroy', $id) . '\')">Delete</button>';
        }

        return $buttons;
    }
}