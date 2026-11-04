<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Display a listing of seminar categories.
     */
    public function index(): View
    {
        $categories = Category::withCount('seminars')->orderBy('name')->get();

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Store a newly created category.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
        ], [
            'name.required' => 'Vui lòng nhập tên chủ đề.',
            'name.unique' => 'Chủ đề này đã tồn tại trong hệ thống.',
        ]);

        Category::create($validated);

        return redirect()->route('admin.categories.index')->with('ok', 'Đã thêm chủ đề mới thành công.');
    }

    /**
     * Update the specified category.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,'.$category->id,
        ], [
            'name.required' => 'Vui lòng nhập tên chủ đề.',
            'name.unique' => 'Chủ đề này đã tồn tại trong hệ thống.',
        ]);

        $category->update($validated);

        return redirect()->route('admin.categories.index')->with('ok', 'Đã lưu thay đổi chủ đề.');
    }

    /**
     * Remove the specified category.
     */
    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('admin.categories.index')->with('ok', 'Đã xóa chủ đề thành công.');
    }
}
