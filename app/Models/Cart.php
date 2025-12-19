<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $table = 'cart'; 
    protected $primaryKey = 'cart_id'; 
    public $incrementing = false; 
    protected $keyType = 'string'; 
    public $timestamps = false; 

    protected $fillable = [
        'cart_id',
        'user_id',
        'product_id',
        'quantity'
    ];
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }
}


