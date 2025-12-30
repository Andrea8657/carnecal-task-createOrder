<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['client_id', 'user_id', 'fecha', 'fecha_entrega', 'total', 'status', 'observacion'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function detalles()
    {
        return $this->hasMany(OrderDetail::class, 'order_id');
    }
}
