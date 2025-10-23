<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'customer_id',
        'user_id',
        'subtotal',
        'tax_amount',
        'discount_amount',
        'total_amount',
        'payment_method',
        'payment_status',
        'notes'
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    // Müşteri ilişkisi
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Satışı yapan personel
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Satış kalemleri
    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    // Fatura numarası oluşturma
    public static function generateInvoiceNumber()
    {
        $year = date('Y');
        $month = date('m');
        
        $lastInvoice = self::where('invoice_number', 'like', "INV-{$year}{$month}-%")
                          ->orderBy('id', 'desc')
                          ->first();

        $sequence = $lastInvoice ? (int)str_replace("INV-{$year}{$month}-", "", $lastInvoice->invoice_number) + 1 : 1;

        return "INV-{$year}{$month}-" . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    // Ödeme yöntemleri
    public static function getPaymentMethods()
    {
        return [
            'cash' => 'Nakit',
            'credit_card' => 'Kredi Kartı',
            'bank_transfer' => 'Banka Havalesi',
            'check' => 'Çek'
        ];
    }

    // Ödeme durumları
    public static function getPaymentStatuses()
    {
        return [
            'paid' => ['label' => 'Ödendi', 'color' => 'success'],
            'pending' => ['label' => 'Bekliyor', 'color' => 'warning'],
            'cancelled' => ['label' => 'İptal Edildi', 'color' => 'danger'],
        ];
    }

    // Accessors
    public function getPaymentMethodLabelAttribute()
    {
        $methods = self::getPaymentMethods();
        return $methods[$this->payment_method] ?? $this->payment_method;
    }

    public function getPaymentStatusLabelAttribute()
    {
        $statuses = self::getPaymentStatuses();
        return $statuses[$this->payment_status]['label'] ?? $this->payment_status;
    }

    public function getPaymentStatusColorAttribute()
    {
        $statuses = self::getPaymentStatuses();
        return $statuses[$this->payment_status]['color'] ?? 'secondary';
    }
}