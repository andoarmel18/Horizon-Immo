<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Signalement extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class, "id_users");
    }

    public function anonnce()
    {
        return $this->belongsTo(Annonce::class, "id_annonce");
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'id_admin');
    }

    public function notification () {
        return $this->hasMany(Notification::class);
    }
}
