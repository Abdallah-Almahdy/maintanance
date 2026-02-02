<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class transactions_names extends Model
{
    use HasFactory;

    protected $table = 'transactions_names';
    protected $fillable = [
        'name',
        'transaction_type',
        'active',
        'created_at',
        'added_by'
    ];
}
