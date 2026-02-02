<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class items_names extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'items_names';
    protected $fillable = [
        'name',
        'active',
        'added_by',
        'updated_by'
    ];
}
