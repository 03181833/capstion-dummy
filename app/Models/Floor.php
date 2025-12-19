<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Floor extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'name',
        'gross_area',
        'net_area',
        'status',
        'type',
        'description',
        'image'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // ' Image URL accessor (Fixes display issue)
    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return null;
        }

        return Storage::url('floors/' . $this->image);
    }

    public function inventories()
{
    return $this->hasMany(Inventory::class);
}

}
