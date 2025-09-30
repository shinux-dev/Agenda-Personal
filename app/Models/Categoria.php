<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    public function contactos()
    {
        return $this->hasMany(Contacto::class);
    }
}