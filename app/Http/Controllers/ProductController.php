<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Milon\Barcode\DNS1D;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $brands = Product::getBrands();
        return view('products.create', compact('brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'purchase_price' => 'required|numeric|min:0',
            'sale_price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'imei' => 'nullable|string|unique:products,imei',
            'color' => 'nullable|string|max:100',
            'storage' => 'nullable|integer',
            'ram' => 'nullable|integer',
            'condition' => 'required|in:new,used,refurbished',
        ]);

        $productData = $request->all();
        $productData['barcode'] = Product::generateBarcode();

        Product::create($productData);

        return redirect()->route('products.index')
            ->with('success', 'Ürün başarıyla oluşturuldu.');
    }

    public function show(Product $product)
    {
        $barcode = (new DNS1D)->getBarcodeHTML($product->barcode, 'C128');
        return view('products.show', compact('product', 'barcode'));
    }

    public function edit(Product $product)
    {
        $brands = Product::getBrands();
        return view('products.edit', compact('product', 'brands'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'purchase_price' => 'required|numeric|min:0',
            'sale_price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'imei' => 'nullable|string|unique:products,imei,' . $product->id,
            'color' => 'nullable|string|max:100',
            'storage' => 'nullable|integer',
            'ram' => 'nullable|integer',
            'condition' => 'required|in:new,used,refurbished',
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')
            ->with('success', 'Ürün başarıyla güncellendi.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')
            ->with('success', 'Ürün başarıyla silindi.');
    }

    public function toggleStatus(Product $product)
    {
        $product->update(['status' => !$product->status]);
        
        $status = $product->status ? 'aktif' : 'pasif';
        return redirect()->route('products.index')
            ->with('success', "Ürün durumu {$status} olarak güncellendi.");
    }

    public function scanBarcode()
    {
        return view('products.scan');
    }

    public function getProductByBarcode($barcode)
    {
        $product = Product::where('barcode', $barcode)->first();
        
        if ($product) {
            return response()->json([
                'success' => true,
                'product' => $product
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Ürün bulunamadı'
        ]);
    }
}