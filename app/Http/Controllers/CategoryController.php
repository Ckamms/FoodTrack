<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('items')
            ->ordered()
            ->paginate(20);
        
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:categories,name',
                'description' => 'nullable|string|max:500',
                'sort_order' => 'nullable|integer|min:0',
                'is_active' => 'boolean',
            ]);

            $validated['slug'] = Str::slug($validated['name']);
            $validated['is_active'] = $request->has('is_active');
            
            $category = Category::create($validated);

            AuditLog::logActivity(
                'create',
                "Created category: {$category->name}",
                'Category',
                $category->id,
                null,
                $category->toArray()
            );

            return redirect()->route('categories.index')
                ->with('success', "Category '{$category->name}' created successfully!");

        } catch (\Exception $e) {
            Log::error('Category Store Error: ' . $e->getMessage());
            return back()->with('error', 'Failed to create category.')->withInput();
        }
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
                'description' => 'nullable|string|max:500',
                'sort_order' => 'nullable|integer|min:0',
                'is_active' => 'boolean',
            ]);

            $validated['slug'] = Str::slug($validated['name']);
            $validated['is_active'] = $request->has('is_active');

            $oldValues = $category->toArray();
            $category->update($validated);

            AuditLog::logActivity(
                'update',
                "Updated category: {$category->name}",
                'Category',
                $category->id,
                $oldValues,
                $category->toArray()
            );

            return redirect()->route('categories.index')
                ->with('success', "Category '{$category->name}' updated successfully!");

        } catch (\Exception $e) {
            Log::error('Category Update Error: ' . $e->getMessage());
            return back()->with('error', 'Failed to update category.')->withInput();
        }
    }

    public function destroy(Category $category)
    {
        try {
            $itemCount = $category->items()->count();
            
            if ($itemCount > 0) {
                return back()->with('warning', 
                    "Cannot delete '{$category->name}' because it has {$itemCount} item(s). Please reassign or delete those items first."
                );
            }

            $categoryName = $category->name;
            
            AuditLog::logActivity(
                'delete',
                "Deleted category: {$categoryName}",
                'Category',
                $category->id,
                $category->toArray(),
                null
            );

            $category->delete();

            return redirect()->route('categories.index')
                ->with('success', "Category '{$categoryName}' deleted successfully!");

        } catch (\Exception $e) {
            Log::error('Category Delete Error: ' . $e->getMessage());
            return back()->with('error', 'Failed to delete category.');
        }
    }
}