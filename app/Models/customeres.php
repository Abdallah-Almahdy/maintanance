<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use mysql_xdevapi\Table;

class customeres extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'customers';
    protected $fillable = [
        'name',
        'address',
        'phone_num',
        'active',
        'added_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

}
