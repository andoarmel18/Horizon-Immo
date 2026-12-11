<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Type_prix extends Model
{

    use HasUuids;

    protected $table = 'type_prixs';
    public function annonces()
    {
        return $this->hasMany(Annonce::class);
    }
}
