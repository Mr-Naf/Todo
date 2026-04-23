<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Todo::orderBy('created_at', 'desc')->get();
        return view('index', ['todos' => $todos]);
    }

    public function store(Request $request)
    {
        if ($request->ajax()) {
            $validated = $request->validate([
                'title' => 'required|string|max:255'
            ]);

            $todo = Todo::create([
                'title' => $validated['title'],
                'status' => 0
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Task added successfully!',
                'todo' => $todo
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Invalid request'], 400);
    }

    public function update(Request $request, $id)
    {
        if ($request->ajax()) {
            $validated = $request->validate([
                'title' => 'required|string|max:255'
            ]);

            $todo = Todo::findOrFail($id);
            $todo->update(['title' => $validated['title']]);

            return response()->json([
                'success' => true,
                'message' => 'Task updated successfully!',
                'todo' => $todo
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Invalid request'], 400);
    }

    public function delete($id)
    {
        $todo = Todo::findOrFail($id);
        $todo->delete();

        return response()->json([
            'success' => true,
            'message' => 'Task deleted successfully!'
        ]);
    }

    public function toggleStatus($id)
    {
        $todo = Todo::findOrFail($id);
        $todo->status = $todo->status == 0 ? 1 : 0;
        $todo->save();

        return response()->json([
            'success' => true,
            'status' => $todo->status,
            'message' => $todo->status ? 'Task marked as completed!' : 'Task marked as pending!'
        ]);
    }
}



