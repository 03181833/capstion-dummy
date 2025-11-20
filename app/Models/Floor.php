<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Floor extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id', 'name', 'gross_area', 'net_area', 'status', 'type', 'description', 'image'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
