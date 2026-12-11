<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    public function conversation (){
        return $this->belongsTo(Conversation::class,"id_conversation");
    }

    public function expediteur () {
        return $this->belongsTo(User::class,"id_expediteur");
    }

    public function piece_jointe() {
        return $this->hasMany(Message_piece::class,"");
    }
}
