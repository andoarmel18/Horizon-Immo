<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Type_transaction extends Model
{
    public function annonces () {
        return $this->hasMany(Annonce::class);
    }
}
