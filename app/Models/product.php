<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'product'; 
    protected $primaryKey = 'product_id'; 
    public $incrementing = false; 
    protected $keyType = 'string'; 
    public $timestamps = false; 

    protected $fillable = [
        'product_id',
        'product_name',
        'product_avatar',
        'product_price',
        'product_describe'
    ];
}


