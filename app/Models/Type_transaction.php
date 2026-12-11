<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Type_transaction extends Model
{
    use HasUuids;
    public function annonces () {
        return $this->hasMany(Annonce::class);
    }
}
