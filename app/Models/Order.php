<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'order'; 
    protected $primaryKey = 'order_id'; 
    public $incrementing = false; 
    protected $keyType = 'string'; 
    public $timestamps = false; 

    protected $fillable = [
        'order_id',
        'product_id',
        'user_id',
        'address',
        'status',
        'quantity',
        'order_price'
    ];
    public function product() {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }
}


