<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'presentacion', 'descripcion', 'precio', 'precio_venta', 'stock', 'subcategory_id'];

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class, 'subcategory_id');
    }

    public function detalles()
    {
        return $this->hasMany(OrderDetail::class, 'product_id');
    }
}
