<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Many to Many relationship
    public function orders()
    {
        return $this->belongsToMany(Order::class);
    }
}
