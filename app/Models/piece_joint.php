<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Piece_joint extends Model
{
    public function annonce(){
        return $this->belongsTo(Annonce::class);
    }
}
