<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Repair extends Model
{
    use HasFactory;

    protected $fillable = [
        'tracking_number',
        'customer_id',
        'product_id',
        'device_name',
        'device_model',
        'imei',
        'problem_description',
        'diagnosis',
        'estimated_cost',
        'final_cost',
        'status',
        'priority',
        'received_date',
        'estimated_delivery_date',
        'completed_date',
        'delivered_date',
        'notes',
        'technician_id'
    ];

    protected $casts = [
        'estimated_cost' => 'decimal:2',
        'final_cost' => 'decimal:2',
        'received_date' => 'date',
        'estimated_delivery_date' => 'date',
        'completed_date' => 'date',
        'delivered_date' => 'date',
    ];

    // Müşteri ilişkisi
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Ürün ilişkisi
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Teknisyen ilişkisi
    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    // Takip numarası oluşturma
    public static function generateTrackingNumber()
    {
        do {
            $trackingNumber = 'HR' . date('Ymd') . rand(100, 999);
        } while (self::where('tracking_number', $trackingNumber)->exists());

        return $trackingNumber;
    }

    // Durum seçenekleri
    public static function getStatusOptions()
    {
        return [
            'pending' => ['label' => 'Beklemede', 'color' => 'secondary'],
            'diagnosed' => ['label' => 'Teşhis Edildi', 'color' => 'info'],
            'repairing' => ['label' => 'Tamir Ediliyor', 'color' => 'warning'],
            'waiting_parts' => ['label' => 'Parça Bekliyor', 'color' => 'danger'],
            'ready' => ['label' => 'Teslime Hazır', 'color' => 'success'],
            'completed' => ['label' => 'Tamamlandı', 'color' => 'primary'],
            'delivered' => ['label' => 'Teslim Edildi', 'color' => 'dark'],
        ];
    }

    // Öncelik seçenekleri
    public static function getPriorityOptions()
    {
        return [
            1 => ['label' => 'Düşük', 'color' => 'success'],
            2 => ['label' => 'Orta', 'color' => 'warning'],
            3 => ['label' => 'Yüksek', 'color' => 'danger'],
        ];
    }

    // Mevcut durumu getir
    public function getStatusLabelAttribute()
    {
        $statuses = self::getStatusOptions();
        return $statuses[$this->status]['label'] ?? $this->status;
    }

    public function getStatusColorAttribute()
    {
        $statuses = self::getStatusOptions();
        return $statuses[$this->status]['color'] ?? 'secondary';
    }

    public function getPriorityLabelAttribute()
    {
        $priorities = self::getPriorityOptions();
        return $priorities[$this->priority]['label'] ?? 'Bilinmiyor';
    }

    public function getPriorityColorAttribute()
    {
        $priorities = self::getPriorityOptions();
        return $priorities[$this->priority]['color'] ?? 'secondary';
    }
}