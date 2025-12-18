<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TaskController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::where('user_id', Auth::id())->latest()->paginate(10);
        return view('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $request->user()->tasks()->create($request->only('title', 'description'));

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        // Not used for this project, index is enough
        return redirect()->route('tasks.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        try {
            $this->authorize('update', $task);
        } catch (AuthorizationException $e) {
            return redirect()->route('tasks.index')->with('error', 'You are not authorized to edit this task.');
        }
        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        // Toggle: Jika true jadi false, jika false jadi true
        $task->update([
            'is_completed' => !$task->is_completed
        ]);
        
        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        try {
            $this->authorize('delete', $task);
        } catch (AuthorizationException $e) {
            return redirect()->route('tasks.index')->with('error', 'You are not authorized to delete this task.');
        }
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
    }

    /**
     * Mark the specified resource as complete.
     */
    public function complete(Task $task)
    {
        try {
            $this->authorize('update', $task);
        } catch (AuthorizationException $e) {
            return redirect()->route('tasks.index')->with('error', 'You are not authorized to update this task.');
        }

        $task->update(['is_completed' => !$task->is_completed]);
        
        return redirect()->route('tasks.index')->with('success', 'Task status updated successfully.');
    }
}
