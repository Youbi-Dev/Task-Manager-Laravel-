<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::where('user_id', Auth::id())->with('category')->orderByDesc('id');

        if ($request->has('filter')) {
            if ($request->filter === 'completed') {
                $query->where('is_completed', 1);
            } elseif ($request->filter === 'active') {
                $query->where('is_completed', 0);
            }
        }

        if ($request->has('category') && $request->category !== 'all') {
            $query->where('category_id', $request->category);
        }

        $tasks = $query->paginate(3);
        $categories = Category::where('user_id', Auth::id())->get();

        return view('tasks.index', compact('tasks', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('user_id', Auth::id())->get();
        return view('tasks.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'category_id' => 'nullable|exists:categories,id',
            'new_category_name' => 'nullable|max:255',
            'new_category_color' => 'nullable|max:7'
        ]);

        $categoryId = $request->category_id;

        // Create new category if provided
        if ($request->filled('new_category_name')) {
            $category = Category::create([
                'name' => $request->new_category_name,
                'color' => $request->new_category_color ?? '#3b82f6',
                'user_id' => Auth::id()
            ]);
            $categoryId = $category->id;
        }

        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'category_id' => $categoryId,
            'user_id' => Auth::id()
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Task created successfully');
    }

    public function edit(Task $task)
    {
        if ($task->user_id != Auth::id()) {
            return redirect()->route('tasks.index')->with('error', 'not allowed');
        }

        $categories = Category::where('user_id', Auth::id())->get();
        return view('tasks.edit', compact('task', 'categories'));
    }

    public function update(Request $request, Task $task)
    {
        if ($task->user_id != Auth::id()) {
            return redirect()->route('tasks.index')->with('error', 'not allowed');
        }

        if ($request->has('title')) {
            $request->validate([
                'title' => 'required|max:255',
                'description' => 'nullable',
                'category_id' => 'nullable|exists:categories,id',
                'new_category_name' => 'nullable|max:255',
                'new_category_color' => 'nullable|max:7'
            ]);

            $categoryId = $request->category_id;

            // Create new category if provided
            if ($request->filled('new_category_name')) {
                $category = Category::create([
                    'name' => $request->new_category_name,
                    'color' => $request->new_category_color ?? '#3b82f6',
                    'user_id' => Auth::id()
                ]);
                $categoryId = $category->id;
            }

            $task->update([
                'title' => $request->title,
                'description' => $request->description,
                'category_id' => $categoryId,
                'is_completed' => $request->has('is_completed') ? 1 : 0
            ]);
        } else {
            $task->update([
                'is_completed' => $request->is_completed
            ]);
        }

        return redirect()->route('tasks.index')
            ->with('success', 'Update completed successfully');
    }

    public function destroy(Task $task)
    {
        if ($task->user_id != Auth::id()) {
            return redirect()->route('tasks.index')->with('error', 'not allowed');
        }

        $task->delete();

        return redirect()->route('tasks.index')
            ->with('danger', 'Deleted successfully');
    }
}