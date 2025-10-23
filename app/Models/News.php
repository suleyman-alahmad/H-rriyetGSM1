<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'type',
        'is_active',
        'start_date',
        'end_date',
        'priority',
        'user_id'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    // Kullanıcı ilişkisi
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Tip seçenekleri
    public static function getTypeOptions()
    {
        return [
            'info' => ['label' => 'Bilgi', 'color' => 'info', 'icon' => 'info-circle'],
            'warning' => ['label' => 'Uyarı', 'color' => 'warning', 'icon' => 'exclamation-triangle'],
            'success' => ['label' => 'Başarı', 'color' => 'success', 'icon' => 'check-circle'],
            'danger' => ['label' => 'Önemli', 'color' => 'danger', 'icon' => 'exclamation-circle'],
        ];
    }

    // Aktif haberleri getir
    public static function getActiveNews()
    {
        return self::where('is_active', true)
                  ->where(function($query) {
                      $query->whereNull('start_date')
                            ->orWhere('start_date', '<=', now());
                  })
                  ->where(function($query) {
                      $query->whereNull('end_date')
                            ->orWhere('end_date', '>=', now());
                  })
                  ->orderBy('priority', 'desc')
                  ->orderBy('created_at', 'desc')
                  ->get();
    }

    // Accessors
    public function getTypeLabelAttribute()
    {
        $types = self::getTypeOptions();
        return $types[$this->type]['label'] ?? $this->type;
    }

    public function getTypeColorAttribute()
    {
        $types = self::getTypeOptions();
        return $types[$this->type]['color'] ?? 'secondary';
    }

    public function getTypeIconAttribute()
    {
        $types = self::getTypeOptions();
        return $types[$this->type]['icon'] ?? 'info-circle';
    }

    // Kısa içerik
    public function getExcerptAttribute()
    {
        return \Str::limit(strip_tags($this->content), 100);
    }
}