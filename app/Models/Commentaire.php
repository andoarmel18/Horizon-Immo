<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commentaire extends Model
{
    // Commentaire parent
    public function parent()
    {
        return $this->belongsTo(
            Commentaire::class,
            'id_commentaire_parent'
        );
    }

    // Commentaires enfants (réponses)
    public function reponses()
    {
        return $this->hasMany(
            Commentaire::class,
            'id_commentaire_parent'
        );
    }

    public function users () {
        return $this->belongsTo(User::class,'id_users');
    }

    public function annonce () {
        return $this->belongsTo(Annonce::class,"id_annonce");
    }

    public function notification () {
        return $this->hasMany(Notification::class);
    }
}
