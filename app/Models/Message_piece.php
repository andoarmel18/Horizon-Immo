<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message_piece extends Model
{
    public function message () {
        return $this->belongsTo(Message::class, "id_message");
    }
}
