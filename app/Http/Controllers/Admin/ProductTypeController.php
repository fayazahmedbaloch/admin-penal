<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductTypeRequest;
use App\Models\ProductType;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductTypeController extends Controller
{
    public function index(): View
    {
        $productTypes = ProductType::latest()->paginate(15);
        return view('admin.product-types.index', compact('productTypes'));
    }

    public function create(): View
    {
        return view('admin.product-types.create');
    }

    public function store(StoreProductTypeRequest $request): RedirectResponse
    {
        $this->authorize('create', ProductType::class);

        $data = $request->validated();
        $data['type'] = $data['name'];

        ProductType::create($data);

        return redirect()->route('admin.product-types.index')
            ->with('success', 'Product Type created successfully');
    }

    public function edit(ProductType $productType): View
    {
        return view('admin.product-types.edit', compact('productType'));
    }

    public function update(StoreProductTypeRequest $request, ProductType $productType): RedirectResponse
    {
        $this->authorize('update', $productType);

        $data = $request->validated();
        $data['type'] = $data['name'];

        $productType->update($data);

        return redirect()->route('admin.product-types.index')
            ->with('success', 'Product Type updated successfully');
    }

    public function destroy(ProductType $productType): RedirectResponse
    {
        $this->authorize('delete', $productType);

        $productType->delete();

        return redirect()->route('admin.product-types.index')
            ->with('success', 'Product Type deleted successfully');
    }

    public function toggleActive(ProductType $productType): RedirectResponse
    {
        $this->authorize('update', $productType);

        $productType->update(['is_active' => !$productType->is_active]);

        $message = $productType->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "Product Type {$message}");
    }
}
