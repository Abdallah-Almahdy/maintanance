<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class items_types extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'items_types';
    protected $fillable = [
        'name',
        'active',
        'added_by',
        'updated_by',
        'created_at',
    ];
}
