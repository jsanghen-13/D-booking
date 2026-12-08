<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'role'       => 'admin',
            'categories' => Category::withCount('reports')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.create', ['role' => 'admin', 'category' => new Category]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:100', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $category = Category::create($data + ['is_active' => true]);

        ActivityLog::record('category.created', $category, ['name' => $category->name]);

        return redirect()->route('admin.categories.index')->with('status', "Category \"{$category->name}\" was created.");
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', ['role' => 'admin', 'category' => $category]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:255'],
            'is_active'   => ['required', 'boolean'],
        ]);

        $category->update($data);

        ActivityLog::record('category.updated', $category, [
            'changes' => Arr::except($category->getChanges(), ['updated_at']),
        ]);

        return redirect()->route('admin.categories.index')->with('status', "Category \"{$category->name}\" was updated.");
    }
}
