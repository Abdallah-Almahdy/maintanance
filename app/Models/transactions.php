<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class transactions extends Model
{
    public $timestamps = false;
    protected $table = 'transactions';
    protected $fillable = [
        'transaction_code',
        'transaction_type',
        'transaction_name',
        'serial',
        'item_id',
        'customer_id',
        'cause',
        'cause_reason',
        'price',
        'salePrice',
        'maintenance_center',
        'fixed',
        'fix_summry',
        'maintenance_expensive',
        'shiping_in_expensive',
        'shiping_out_expensive',
        'expensive_totlal',
        'fatorah_serial',
        'reciver',
        'customer_saled_to_id',
        'sender',
        'mandob',
        'created_at',
        'added_by',
        'updated_by',
        'updated_at'
    ];
}
