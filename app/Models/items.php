<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class items extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'items';
    protected $fillable = [
        'code',
        'item_name_id',
        'serial',
        'model',
        'photo',
        'item_type_id',
        'active',
        'created_at',
        'added_by',
        'updated_by',
        'updated_at'
    ];
}
