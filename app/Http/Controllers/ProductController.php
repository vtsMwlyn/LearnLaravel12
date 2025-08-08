<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductCategory;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(){
        return view('products.index', [
            'products' => Product::filter(request(['name', 'variant']))->orderBy('stock', 'desc')->get(),
        ]);
    }

    public function create(){
        return view('products.create', [
            'categories' => Category::all()
        ]);
    }

    public function store(Request $request){
        // Validasi
        $validData = $request->validate([
            'name' => 'required|string',
            'variant' => 'required|string',
            'stock' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required',
        ]);

        try {
            DB::beginTransaction();

            // Simpen datanya
            $product = Product::create([
                'name' => $validData['name'],
                'variant' => $validData['variant'],
                'stock' => $validData['stock'],
                'price' => $validData['price'],
            ]);

            // Generate product category
            foreach($validData['category_id'] as $category_id){
                ProductCategory::create([
                    'product_id' => $product->id,
                    'category_id' => $category_id,
                ]);
            }

            DB::commit();
        }
        catch(Exception $e){
            DB::rollback();

            throw $e;
        }

        // Redirect
        return redirect()->route('index-product')->with('success', 'Product has been stored successfully!');
    }

    public function edit($product_id){
        return view('products.edit', [
            'product' => Product::find($product_id),
            'categories' => Category::all()
        ]);
    }

    public function update(Request $request, $product_id){
        // Validasi
        $validData = $request->validate([
            'name' => 'required|string',
            'variant' => 'required|string',
            'stock' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required',
        ]);

        // Update produk yang diinginkan
        $targettedProduct = Product::find($product_id);

        $targettedProduct->update([
            'name' => $validData['name'],
            'variant' => $validData['variant'],
            'stock' => $validData['stock'],
            'price' => $validData['price'],
        ]);

        // Hapus yang lama, ganti baru
        $targettedProduct->product_categories()->delete();

        foreach($validData['category_id'] as $category_id){
            ProductCategory::create([
                'product_id' => $targettedProduct->id,
                'category_id' => $category_id,
            ]);
        }

        // Redirect
        return redirect()->route('index-product')->with('success', 'Product has been updated successfully!');
    }

    public function destroy($product_id){
        Product::find($product_id)->delete();

        // Redirect
        return back()->with('success', 'Product has been deleted successfully!');
    }
}
