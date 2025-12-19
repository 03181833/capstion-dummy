<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Show create form
    public function create()
    {
        return view('products.create');
    }

    // Store new product
   public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'type' => 'required|in:installment,rental',
        'expiry_date' => 'nullable|date',
        'is_active' => 'required|boolean',

        'dp_percentage' => 'required_if:type,installment|nullable|numeric|min:0|max:100',
        'possession_percentage' => 'required_if:type,installment|nullable|numeric|min:0|max:100',
        'no_of_installments' => 'required_if:type,installment|nullable|integer|min:1',
        'installment_plan' => 'required_if:type,installment|nullable|string|max:255',

        'max_rental_percentage' => 'required_if:type,rental|nullable|numeric|min:0|max:100',
        'min_rental_percentage' => 'required_if:type,rental|nullable|numeric|min:0|max:100',
    ]);

    Product::create($validated);

    // Redirect to listing page
    return redirect()->route('products.index')
                     ->with('success', 'Product created successfully!');
}


    // List all products
    public function index()
{
    // Get products with 2 to 8 installments
    $products = Product::installmentRange(2, 8)->paginate(10);

    // Or, if you also want only active products 
    // $products = Product::active()->installmentRange(2, 8)->paginate(10);

    return view('products.index', compact('products'));
}

// Show single product details  
public function show($id)
{
    $product = Product::findOrFail($id);
    return view('products.show', compact('product'));
}

    // Show edit form
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    // Update product
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:installment,rental',
            'expiry_date' => 'nullable|date',
            'is_active' => 'required|boolean',

            'dp_percentage' => 'required_if:type,installment|nullable|numeric|min:0|max:100',
            'possession_percentage' => 'required_if:type,installment|nullable|numeric|min:0|max:100',
            'no_of_installments' => 'required_if:type,installment|nullable|integer|min:1',
            'installment_plan' => 'required_if:type,installment|nullable|string|max:255',

            'max_rental_percentage' => 'required_if:type,rental|nullable|numeric|min:0|max:100',
            'min_rental_percentage' => 'required_if:type,rental|nullable|numeric|min:0|max:100',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Product updated successfully!');
    }

    // Delete product
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully!');
    }
}
