<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class items_owners extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'items_owners';
    protected $fillable = [
        'customer_id',
        'item_id',
        'item_active',
        'added_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];
}
