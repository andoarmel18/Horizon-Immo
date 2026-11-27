<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    public function destinataire () {
        return $this->belongsTo(User::class,"id_destinataire");
    }
    public function acteur () {
        return $this->belongsTo(User::class,"id_acteur");
    }
    public function annonce () {
        return $this->belongsTo(Annonce::class,"id_annonce");
    }
    public function conversation () {
        return $this->belongsTo(Conversation::class,"id_conversation");
    }
    public function commentaire () {
        return $this->belongsTo(Commentaire::class,"id_commentaire");
    }
    public function signalement () {
        return $this->belongsTo(Signalement::class,"id_signalement");
    }
}
