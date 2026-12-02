<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\Audit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->withCount('transactions')
            ->orderByDesc('transactions_count')
            ->orderBy('name')
            ->get();

        return view('admin.categories.index', [
            'groups' => [
                'income' => $categories->where('type', 'income'),
                'expense' => $categories->where('type', 'expense'),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['income', 'expense'])],
            'name' => ['required', 'string', 'max:100', Rule::unique('categories')->where('type', $request->input('type'))],
        ], [], ['type' => 'jenis', 'name' => 'nama kategori']);

        $category = Category::query()->create($data);
        Audit::log('category.created', $category, null, $category->toArray());

        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $used = $category->transactions()->exists();
        $type = $used ? $category->type : $request->input('type', $category->type);

        $data = $request->validate([
            'type' => ['required', Rule::in(['income', 'expense'])],
            'name' => ['required', 'string', 'max:100', Rule::unique('categories')->where('type', $type)->ignore($category)],
        ], [], ['type' => 'jenis', 'name' => 'nama kategori']);

        if ($used) {
            $data['type'] = $category->type;
        }

        $old = $category->toArray();
        $category->update($data);
        Audit::log('category.updated', $category, $old, $category->toArray());

        return back()->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->transactions()->exists()) {
            return back()->with('error', 'Kategori sudah dipakai transaksi dan tidak bisa dihapus.');
        }

        Audit::log('category.deleted', $category, $category->toArray());
        $category->delete();

        return back()->with('success', 'Kategori dihapus.');
    }
}
