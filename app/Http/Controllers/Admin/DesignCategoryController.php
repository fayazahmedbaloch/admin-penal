<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDesignCategoryRequest;
use App\Models\DesignCategory;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DesignCategoryController extends Controller
{
    public function index(): View
    {
        $categories = DesignCategory::latest()->paginate(15);
        return view('admin.design-categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.design-categories.create');
    }

    public function store(StoreDesignCategoryRequest $request): RedirectResponse
    {
        $this->authorize('create', DesignCategory::class);

        DesignCategory::create($request->validated());

        return redirect()->route('admin.design-categories.index')
            ->with('success', 'Category created successfully');
    }

    public function edit(DesignCategory $designCategory): View
    {
        return view('admin.design-categories.edit', compact('designCategory'));
    }

    public function update(StoreDesignCategoryRequest $request, DesignCategory $designCategory): RedirectResponse
    {
        $this->authorize('update', $designCategory);

        $designCategory->update($request->validated());

        return redirect()->route('admin.design-categories.index')
            ->with('success', 'Category updated successfully');
    }

    public function destroy(DesignCategory $designCategory): RedirectResponse
    {
        $this->authorize('delete', $designCategory);

        $designCategory->delete();

        return redirect()->route('admin.design-categories.index')
            ->with('success', 'Category deleted successfully');
    }

    public function toggleActive(DesignCategory $designCategory): RedirectResponse
    {
        $this->authorize('update', $designCategory);

        $designCategory->update(['is_active' => !$designCategory->is_active]);

        $message = $designCategory->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "Category {$message}");
    }
}
