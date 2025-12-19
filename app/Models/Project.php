<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'gross_area',
        'net_area',
        'lat',
        'lng',
        'type',
        'desc',
        'image'
    ];

    public function floors()
    {
        return $this->hasMany(Floor::class);
    }

    public function inventories()
    {
        return $this->hasMany(Inventory::class);
    }

}
