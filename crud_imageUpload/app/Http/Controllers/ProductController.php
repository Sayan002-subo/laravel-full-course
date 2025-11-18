<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Dotenv\Validator;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $product = Product::get();
        return view('products.index',['products'=>$product]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|min:3',
            'sku' => 'required|unique:products,sku',
            'price' => 'required|numeric',
            'status' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'name.required' => 'Name field is required',
            'name.min' => 'Minimum characters must be 3',
        ]);

        // Handle file upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $imagePath = $image->storeAs('products', $imageName, 'public');
        }

        // Save to database
        Product::create([
            'name' => $validated['name'],
            'sku' => $validated['sku'],
            'price' => $validated['price'],
            'status' => $validated['status'],
            'image' => $imagePath,
        ]);

        return redirect('/products')->with('success', 'Product created successfully.');


    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $productedit = Product::find($id);
        return view('products.edit', ['product' => $productedit]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|min:3',
        'sku' => 'required|unique:products,sku,' . $id,
        'price' => 'required|numeric',
        'status' => 'required',
        'image' => 'image|mimes:jpeg,png,jpg|max:2048',
    ]);

    // Handle image upload
    if ($request->hasFile('image')) {
        // Delete old image
        if ($product->image && \Storage::disk('public')->exists($product->image)) {
            \Storage::disk('public')->delete($product->image);
        }

        // Store new image
        $image = $request->file('image');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $imagePath = $image->storeAs('products', $imageName, 'public');
    } else {
        $imagePath = $product->image; // Keep old image if not replaced
    }

    // Update product
    $product->update([
        'name' => $validated['name'],
        'sku' => $validated['sku'],
        'price' => $validated['price'],
        'status' => $validated['status'],
        'image' => $imagePath,
    ]);

    return redirect('/products')->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product, $id)
    {
        $product = Product::findOrFail($id);

    // Delete the image from storage (if exists)
    if ($product->image && \Storage::disk('public')->exists($product->image)) {
        \Storage::disk('public')->delete($product->image);
    }

    // Delete the product
    $product->delete();

    return redirect('/products');
    }
}
