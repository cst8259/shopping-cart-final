<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    // inverse one to many
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // many to many
    public function products()
    {
        return $this->belongsToMany(Product::class)
            ->withPivot('quantity');
    }
}
