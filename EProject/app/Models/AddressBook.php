<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AddressBook extends Model
{
  


    protected $fillable = [
        'user_id',
        'name',
        'address',
        'email',
        'workphone',
        'cellphone',
        'dateofbirth',
        'category',
        'city',
        'country',
        'remarks',
        'is_default'
    ];
 public function user()
    {
        return $this->belongsTo(User::class);
    }
}
