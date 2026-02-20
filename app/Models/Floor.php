<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Floor extends Model
{
    use HasFactory;

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'project_id',
        'name',
        'gross_area',
        'net_area',
        'status',
        'type',
        'description',
        'image',
    ];

    /**
     * Mutator: store floor name in uppercase
     */
    public function setNameAttribute($value): void
    {
        $this->attributes['name'] = strtoupper(trim($value));
    }

    /**
     * Relationship: Floor belongs to Project
     */
    public function project()
    {
         return $this->belongsTo(Project::class);
    }

    /**
     * Relationship: Floor has many inventories
     */
    public function inventories()
    {
        return $this->hasMany(Inventory::class);
    }

    /**
     * Accessor: full image URL
     */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image
            ? Storage::url('public/images/' . $this->image)
            : null;
    }

    public static function log(): string
    {
        return "Floor Log";
    }
}
