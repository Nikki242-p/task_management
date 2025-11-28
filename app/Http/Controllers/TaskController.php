<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Models\TaskDocument;
use App\Http\Requests\TaskRequest;
use App\Helpers\PermissionHelper;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class TaskController extends BaseController
{
    protected $viewPath = 'tasks';
    protected $routeName = 'tasks';
    protected $resourceName = 'tasks';
    
    protected $tableColumns = [
        ['label' => 'ID', 'data' => 'id', 'name' => 'id'],
        ['label' => 'Title', 'data' => 'title', 'name' => 'title'],
        ['label' => 'Priority', 'data' => 'priority', 'name' => 'priority'],
        ['label' => 'Status', 'data' => 'status', 'name' => 'status'],
        ['label' => 'Deadline', 'data' => 'deadline', 'name' => 'deadline'],
        ['label' => 'Created By', 'data' => 'created_by', 'name' => 'user.name'],
        ['label' => 'Assigned To', 'data' => 'assigned_to_name', 'name' => 'assignedUser.name'],
        ['label' => 'Action', 'data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
    ];

    public function index(Request $request)
    {
        $this->checkPermission('view');

        if ($request->ajax()) {
            $query = Task::with(['user', 'assignedUser']);
            
            if (!auth()->user()->hasRole('admin')) {
                $query->where(function($q) {
                    $q->where('user_id', auth()->id())
                      ->orWhere('assigned_to', auth()->id());
                });
            }

            return DataTables::of($query)
                ->addColumn('action', function ($task) {
                    return $this->getActionButtons($task);
                })
                ->addColumn('created_by', function ($task) {
                    return $task->user->name ?? 'N/A';
                })
                ->addColumn('assigned_to_name', function ($task) {
                    return $task->assignedUser->name ?? 'Unassigned';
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
        $users = User::all();
        $priorities = config('custom.task.priority');
        $statuses = config('custom.task.status');
        return view($this->viewPath . '.form', compact('users', 'priorities', 'statuses'));
    }

    public function store(TaskRequest $request)
    {
        $this->checkPermission('create');

        $validated = $request->validated();

        $validated['user_id'] = auth()->id();
        $task = Task::create($validated);

        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('task_documents', $fileName, 'public');
                
                TaskDocument::create([
                    'task_id' => $task->id,
                    'file_name' => $fileName,
                    'file_path' => $filePath,
                    'file_type' => $file->getClientOriginalExtension(),
                    'file_size' => $file->getSize()
                ]);
            }
        }

        return redirect()->route($this->routeName . '.index')->with('success', 'Task created successfully.');
    }

    public function show(Task $task)
    {
        $this->checkPermission('view', $task);
        return view($this->viewPath . '.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $this->checkPermission('edit', $task);
        $users = User::all();
        $priorities = config('custom.task.priority');
        $statuses = config('custom.task.status');
        return view($this->viewPath . '.form', compact('task', 'users', 'priorities', 'statuses'));
    }

    public function update(TaskRequest $request, Task $task)
    {
        $this->checkPermission('edit', $task);

        $validated = $request->validated();

        $task->update($validated);

        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('task_documents', $fileName, 'public');
                
                TaskDocument::create([
                    'task_id' => $task->id,
                    'file_name' => $fileName,
                    'file_path' => $filePath,
                    'file_type' => $file->getClientOriginalExtension(),
                    'file_size' => $file->getSize()
                ]);
            }
        }

        return redirect()->route($this->routeName . '.index')->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        $this->checkPermission('delete', $task);
        $task->delete();
        return redirect()->route($this->routeName . '.index')->with('success', 'Task deleted successfully.');
    }

    public function deleteDocument($id)
    {
        $document = TaskDocument::findOrFail($id);
        $task = $document->task;
        
        $this->checkPermission('delete', $task);

        \Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return back()->with('success', 'Document deleted successfully.');
    }


}
