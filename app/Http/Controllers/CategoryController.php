<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', Category::class);

        $categories = Category::query()
            ->withCount('tickets')
            ->orderBy('name')
            ->paginate(10);

        return view('categories.index', compact('categories'));
    }

    public function create(): View
    {
        Gate::authorize('create', Category::class);

        return view('categories.create');
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        Gate::authorize('create', Category::class);

        Category::create([
            'name' => $request->validated('name'),
            'description' => $request->validated('description'),
            'default_sla_hours' => $request->validated('default_sla_hours'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori layanan berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        Gate::authorize('update', $category);

        return view('categories.edit', compact('category'));
    }

    public function update(StoreCategoryRequest $request, Category $category): RedirectResponse
    {
        Gate::authorize('update', $category);

        $category->update([
            'name' => $request->validated('name'),
            'description' => $request->validated('description'),
            'default_sla_hours' => $request->validated('default_sla_hours'),
            'is_active' => $request->boolean('is_active', false),
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori layanan berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        Gate::authorize('delete', $category);

        if ($category->tickets()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh tiket. Anda dapat menonaktifkannya.');
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Kategori layanan berhasil dihapus.');
    }
}
