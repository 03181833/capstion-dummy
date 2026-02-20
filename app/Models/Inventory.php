<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'floor_id',
        'inventory_name',
        'rate_per_sqft',
        'total_sqft',
        'total_amount',
        'is_active',
        'product_ids',
    ];

    protected $casts = [
        'product_ids' => 'array',
        'is_active' => 'boolean',
        'rate_per_sqft' => 'decimal:2', 
        'total_sqft' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function floor()
    {
        return $this->belongsTo(Floor::class);
    }

    // Accessor
    public function getProjectNameAttribute()
    {
        return $this->project->name ?? null;
    }

    public function getFloorNameAttribute()
    {
        return $this->floor->name ?? null;
    }

    // Auto calculate total_amount
    protected static function booted()
    {
        static::saving(function ($inventory) {
            if (!is_null($inventory->rate_per_sqft) && !is_null($inventory->total_sqft)) {
                $inventory->total_amount = round($inventory->rate_per_sqft * $inventory->total_sqft, 2);
            }
        });
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'inventory_product', 'inventory_id', 'product_id');
    }
}
