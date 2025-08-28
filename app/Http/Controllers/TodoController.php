<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TodoController extends Controller
{
    //
    public function index()
    {
        $tasks = \App\Models\Todo::all();
        return view ('todos.index', compact('tasks'));
    }



    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
        ]);

        \App\Models\Todo::create([
            'title' => $request->title,
        ]);

        return redirect()->route('todos.index');
    }


    public function destroy($id)
    {
        $task = \App\Models\Todo::findOrFail($id);
        $task->delete();

        return redirect()->back();
    }
}
