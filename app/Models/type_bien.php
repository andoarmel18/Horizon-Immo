<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Type_bien extends Model
{
    public function annonce () {
        return $this->hasMany(Annonce::class);
    }

}
