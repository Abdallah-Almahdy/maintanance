<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class maintenance_centers extends Model
{
    use HasFactory;

    protected $table = 'maintenance_center';
    protected $fillable = [
        'name',
        'address',
        'phone_num',
        'active',
        'added_by',
        'updated_by'
    ];
}
