<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'type_media',
    'url',
    'est_principal',
    'ordre',
    'id_annonce',
])]
class Piece_joint extends Model
{
    use HasUuids;

    protected $table = 'piece_joints';
    public function annonce(){
        return $this->belongsTo(Annonce::class,'id_annonce');
    }
}
