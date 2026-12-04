<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Type_bien extends Model
{
    use HasUuids;
    public function annonce () {
        return $this->hasMany(Annonce::class);
    }

}
