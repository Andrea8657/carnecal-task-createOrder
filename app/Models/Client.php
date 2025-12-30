<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Client extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'documento', 'direccion', 'telefono', 'email'];

    public function orders()
    {
        return $this->hasMany(Order::class, 'client_id');
    }
}
