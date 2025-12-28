<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;


class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $tasks = Task::latest()->get(); // fetch all tasks from DB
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
    // 1. Validate input
    $request->validate([
        'title' => 'required',
        'priority' => 'required|in:Low,Medium,High',
    ]);

    // 2. Save task to database
    Task::create([
        'title' => $request->title,
        'description' => $request->description,
        'priority' => $request->priority,
        'status' => 'Pending',
    ]);

    // 3. Redirect back to task list
    return redirect('/tasks')->with('success', 'Task added successfully!');
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
{
    $task = Task::findOrFail($id);
    return view('tasks.edit', compact('task'));
}


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    $request->validate([
        'title' => 'required',
        'priority' => 'required|in:Low,Medium,High',
        'status' => 'required|in:Pending,Completed',
    ]);

    $task = Task::findOrFail($id);

    $task->update([
        'title' => $request->title,
        'description' => $request->description,
        'priority' => $request->priority,
        'status' => $request->status,
    ]);

    return redirect('/tasks')->with('success', 'Task updated successfully!');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
{
    $task = Task::findOrFail($id);
    $task->delete();

    return redirect('/tasks')->with('success', 'Task deleted successfully!');
}

}
