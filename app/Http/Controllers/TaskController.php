<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Ver todas las tareas
    public function index()
    {
        $tasks = Task::latest()->get();
        return view('tasks.index', compact('tasks'));
    }

    // Guardar una tarea nueva
    public function store(Request $request)
    {
        $request->validate(['title' => 'required|max:255']);
        Task::create(['title' => $request->title]);
        return back();
    }

    // Cambiar estado (Completada/Pendiente)
    public function update(Task $task)
    {
        $task->update(['completed' => !$task->completed]);
        return back();
    }

    // Eliminar la tarea
    public function destroy(Task $task)
    {
        $task->delete();
        return back();
    }
}