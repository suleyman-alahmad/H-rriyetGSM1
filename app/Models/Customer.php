<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'tc_kimlik'
    ];

    // Bakım kayıtları ilişkisi
    public function repairs()
    {
        return $this->hasMany(Repair::class);
    }

    // Telefon formatı
    public function getFormattedPhoneAttribute()
    {
        $phone = $this->phone;
        if (strlen($phone) == 10) {
            return preg_replace('/(\d{3})(\d{3})(\d{4})/', '($1) $2 $3', $phone);
        }
        return $phone;
    }
}