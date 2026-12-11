<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'Titre',
    'Description',
    'prix',
    'surface',
    'nb_piece',
    'nb_chamre',
    'adresse',
    'ville',
    'quartier',
    'latitude',
    'longitude',
    'periodicite_loyer',
    'caution',
    'status',
    'nb_vues',
    'id_users',
    'id_type_bien',
    'id_type_transaction',
    'id_type_prix',
])]
class Annonce extends Model
{
    use HasUuids;
    public function reaction()
    {
        return $this->belongsToMany(User::class, 'reactions');
    }

    public function favoris()
    {
        return $this->belongsToMany(User::class, 'favoris');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_users');
    }

    public function type_bien()
    {
        return $this->belongsTo(Type_bien::class, 'id_type_bien');
    }

    public function type_transaction()
    {
        return $this->belongsTo(Type_transaction::class, 'id_type_transaction');
    }

    public function type_prix()
    {
        return $this->belongsTo(Type_prix::class, 'id_type_prix');
    }

    public function piece_joints()
    {
        return $this->hasMany(Piece_joint::class,'id_annonce');
    }

    public function commentaire()
    {
        return $this->hasMany(Commentaire::class);
    }

    public function signaler()
    {
        return $this->hasMany(Signalement::class);
    }

    public function conversation()
    {
        return $this->hasMany(Conversation::class);
    }

    public function notification()
    {
        return $this->hasMany(Notification::class);
    }
}
