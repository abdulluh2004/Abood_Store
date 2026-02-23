<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    Protected $fillable = ['user_id' , 'total_amount' , 'status' , 'stripe_session_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order_items()
    {
        return $this->hasMany(Order_item::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
