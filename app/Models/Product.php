<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'type',
        'dp_percentage',
        'possession_percentage',
        'no_of_installments',
        'installment_plan',
        'max_rental_percentage',
        'min_rental_percentage',
        'expiry_date',
        'is_active'
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->where('expiry_date', '>', now());
    }

    public function scopeInstallmentRange($query, $min, $max)
    {
        return $query->whereBetween('no_of_installments', [$min, $max]);
    }
}
