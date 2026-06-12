<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductSize;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductSizeController extends Controller
{
    public function index(): View
    {
        $sizes = ProductSize::latest()->paginate(15);
        return view('admin.product-sizes.index', compact('sizes'));
    }

    public function create(): View
    {
        return view('admin.product-sizes.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:product_sizes,name',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        ProductSize::create([
            'name' => $request->name,
            'sort_order' => $request->input('sort_order', 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.product-sizes.index')
            ->with('success', 'Product size created successfully');
    }

    public function edit(ProductSize $productSize): View
    {
        return view('admin.product-sizes.edit', compact('productSize'));
    }

    public function update(Request $request, ProductSize $productSize): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:product_sizes,name,' . $productSize->id,
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        $productSize->update([
            'name' => $request->name,
            'sort_order' => $request->input('sort_order', 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.product-sizes.index')
            ->with('success', 'Product size updated successfully');
    }

    public function destroy(ProductSize $productSize): RedirectResponse
    {
        $productSize->delete();

        return redirect()->route('admin.product-sizes.index')
            ->with('success', 'Product size deleted successfully');
    }
}
