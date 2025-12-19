<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = 'user'; 
    protected $primaryKey = 'user_id'; 
    public $incrementing = false; 
    protected $keyType = 'string'; 
    public $timestamps = false; 

    protected $fillable = [
        'user_id',
        'user_fullname',
        'user_account',
        'user_password',
        'phone_number',
        'role'
    ];
}


