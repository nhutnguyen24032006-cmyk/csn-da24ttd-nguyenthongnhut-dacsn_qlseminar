<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller quản lý danh mục Chủ đề chuyên môn của các buổi seminar.
 */
class CategoryController extends Controller
{
    /**
     * Hiển thị danh sách chủ đề kèm số lượng seminar thuộc mỗi chủ đề.
     */
    public function index(): View
    {
        $categories = Category::withCount('seminars')->orderBy('name')->get();

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Tạo mới một chủ đề chuyên môn (kiểm tra trùng tên).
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
     * Cập nhật tên của chủ đề chuyên môn hiện có.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        // Bỏ qua ID của chính bản ghi đang sửa khi kiểm tra unique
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
     * Xóa một chủ đề khỏi hệ thống.
     */
    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('admin.categories.index')->with('ok', 'Đã xóa chủ đề thành công.');
    }
}
