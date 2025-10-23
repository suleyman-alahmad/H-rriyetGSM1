<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with(['customer', 'user', 'items.product'])
                    ->latest()
                    ->get();
        
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $products = Product::where('status', true)->where('stock_quantity', '>', 0)->get();
        $customers = Customer::all();
        $invoiceNumber = Sale::generateInvoiceNumber();
        
        return view('sales.create', compact('products', 'customers', 'invoiceNumber'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'payment_method' => 'required|in:cash,credit_card,bank_transfer,check',
            'payment_status' => 'required|in:paid,pending,cancelled',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'discount_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            // Sepet toplamlarını hesapla
            $subtotal = 0;
            $items = [];

            foreach ($request->items as $itemData) {
                $product = Product::find($itemData['product_id']);
                
                // Stok kontrolü
                if (!$product->hasEnoughStock($itemData['quantity'])) {
                    throw new \Exception("{$product->name} ürününden yeterli stok bulunmuyor. Mevcut stok: {$product->stock_quantity}");
                }

                $unitPrice = $product->sale_price;
                $totalPrice = $unitPrice * $itemData['quantity'];

                $items[] = [
                    'product_id' => $product->id,
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                ];

                $subtotal += $totalPrice;

                // Stok azalt
                $product->decreaseStock($itemData['quantity']);
            }

            // Vergi ve indirim hesapla
            $taxRate = $request->tax_rate ?? 0;
            $taxAmount = ($subtotal * $taxRate) / 100;
            $discountAmount = $request->discount_amount ?? 0;
            $totalAmount = $subtotal + $taxAmount - $discountAmount;

            // Satış kaydını oluştur
            $sale = Sale::create([
                'invoice_number' => Sale::generateInvoiceNumber(),
                'customer_id' => $request->customer_id,
                'user_id' => auth()->id(),
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_status,
                'notes' => $request->notes,
            ]);

            // Satış kalemlerini kaydet
            foreach ($items as $item) {
                $sale->items()->create($item);
            }

            DB::commit();

            return redirect()->route('sales.show', $sale)
                ->with('success', 'Satış başarıyla tamamlandı. Fatura No: ' . $sale->invoice_number);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Satış işlemi sırasında hata oluştu: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(Sale $sale)
    {
        $sale->load(['customer', 'user', 'items.product']);
        return view('sales.show', compact('sale'));
    }

    public function destroy(Sale $sale)
    {
        DB::beginTransaction();

        try {
            // Stokları geri ekle
            foreach ($sale->items as $item) {
                $product = $item->product;
                $product->increaseStock($item->quantity);
            }

            // Satışı sil
            $sale->delete();

            DB::commit();

            return redirect()->route('sales.index')
                ->with('success', 'Satış kaydı başarıyla silindi ve stoklar geri eklendi.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('sales.index')
                ->with('error', 'Silme işlemi sırasında hata oluştu: ' . $e->getMessage());
        }
    }

    public function printInvoice(Sale $sale)
    {
        $sale->load(['customer', 'user', 'items.product']);
        return view('sales.print', compact('sale'));
    }

    public function getProductByBarcode($barcode)
    {
        $product = Product::where('barcode', $barcode)
                         ->where('status', true)
                         ->where('stock_quantity', '>', 0)
                         ->first();

        if ($product) {
            return response()->json([
                'success' => true,
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'brand' => $product->brand,
                    'model' => $product->model,
                    'sale_price' => $product->sale_price,
                    'stock_quantity' => $product->stock_quantity,
                    'barcode' => $product->barcode
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Ürün bulunamadı veya stokta yok'
        ]);
    }
}