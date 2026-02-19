<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BackupTrait;


class UserOrder extends Model
{
    use HasFactory;
    use BackupTrait;
    protected $table = 'user_orders';

    // Mass Assignable fields
    protected $fillable = [
         'user_id', 
        'full_name',
        'email',
        'phone_number',
        'product_name',
        'quantity',
        'delivery_address',
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}