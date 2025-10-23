<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'brand',
        'model',
        'description',
        'purchase_price',
        'sale_price',
        'stock_quantity',
        'barcode',
        'imei',
        'color',
        'storage',
        'ram',
        'condition',
        'status'
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'status' => 'boolean'
    ];

    // Barkod oluşturma metodu
    public static function generateBarcode()
    {
        do {
            $barcode = '88' . rand(1000000000, 9999999999);
        } while (self::where('barcode', $barcode)->exists());

        return $barcode;
    }

    // Stok durumu
    public function getStockStatusAttribute()
    {
        if ($this->stock_quantity == 0) {
            return ['status' => 'danger', 'text' => 'Stok Yok'];
        } elseif ($this->stock_quantity < 5) {
            return ['status' => 'warning', 'text' => 'Az Stok'];
        } else {
            return ['status' => 'success', 'text' => 'Stokta Var'];
        }
    }
    // ... existing code

// Stok güncelleme metodu
public function updateStock($quantity)
{
    $this->stock_quantity += $quantity;
    $this->save();
}

// Yeterli stok kontrolü
public function hasEnoughStock($quantity)
{
    return $this->stock_quantity >= $quantity;
}

// Stok azaltma
public function decreaseStock($quantity)
{
    if ($this->hasEnoughStock($quantity)) {
        $this->updateStock(-$quantity);
        return true;
    }
    return false;
}

// Stok artırma
public function increaseStock($quantity)
{
    $this->updateStock($quantity);
    return true;
}

    // Marka seçenekleri
    public static function getBrands()
    {
        return [
            'Apple' => 'Apple',
            'Samsung' => 'Samsung',
            'Xiaomi' => 'Xiaomi',
            'Huawei' => 'Huawei',
            'Oppo' => 'Oppo',
            'Vivo' => 'Vivo',
            'Realme' => 'Realme',
            'Nokia' => 'Nokia',
            'General Mobile' => 'General Mobile',
            'Diğer' => 'Diğer'
        ];
    }
}