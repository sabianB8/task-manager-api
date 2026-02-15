<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Validators\TaskValidator;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function getAllTasks()
    {
        return response()->json(Task::all());
    }

    public function createTask(Request $request)
    {
        $validated = TaskValidator::validate($request->all());
        $task = Task::create($validated);
        return response()->json($task);
    }

    public function getTaskById($id)
    {
        $task = Task::findOrFail($id);
        return response()->json($task);
    }

    public function updateTask(Request $request, Task $task)
    {
        $validated = TaskValidator::validateUpdate($request->all());
        $task->update($validated);
        return response()->json($task);
    }

    public function deleteTask(Task $task)
    {
        $task->delete();
        return response()->json(null);
    }
}