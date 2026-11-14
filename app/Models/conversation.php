<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    public function annonce () {
        return $this->belongsTo(Annonce::class,"id_annonce");
    }

    public function initiateur (){
        return $this->belongsTo(User::class,"id_initiateur");
    }

    public function message () {
        return $this->hasMany(Message::class);
    }

    public function notification () {
        return $this->hasMany(Notification::class);
    }
}
