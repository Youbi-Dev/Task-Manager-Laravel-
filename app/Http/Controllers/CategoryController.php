<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::where('user_id', Auth::id())->get();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'color' => 'required|max:7'
        ]);

        Category::create([
            'name' => $request->name,
            'color' => $request->color,
            'user_id' => Auth::id()
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Category created successfully');
    }

    public function edit(Category $category)
    {
        if ($category->user_id != Auth::id()) {
            return redirect()->route('categories.index')->with('error', 'not allowed');
        }

        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        if ($category->user_id != Auth::id()) {
            return redirect()->route('categories.index')->with('error', 'not allowed');
        }

        $request->validate([
            'name' => 'required|max:255',
            'color' => 'required|max:7'
        ]);

        $category->update([
            'name' => $request->name,
            'color' => $request->color
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Category updated successfully');
    }

    public function destroy(Category $category)
    {
        if ($category->user_id != Auth::id()) {
            return redirect()->route('categories.index')->with('error', 'not allowed');
        }

        // Set tasks category to null before deleting
        $category->tasks()->update(['category_id' => null]);
        $category->delete();

        return redirect()->route('categories.index')
            ->with('danger', 'Category deleted successfully');
    }
}