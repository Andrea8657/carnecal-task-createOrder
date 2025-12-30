<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = ['fecha', 'valor_total'];

    public function items()
    {
        return $this->hasMany(InventoryProduct::class);
    }
}
