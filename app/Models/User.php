<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'statut', 'first_name', 'telephone', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasUuids;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'telephone' => 'hashed',
        ];
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            set: fn($value) => strtoupper($value),
        );
    }

    protected function firstName(): Attribute
    {
        return Attribute::make(
            set: fn($value) => ucfirst(strtolower($value)),
        );
    }

    public function reaction()
    {
        return $this->belongsToMany(Annonce::class, 'reactions');
    }

    public function favoris()
    {
        return $this->belongsToMany(Annonce::class, 'favoris');
    }

    public function annonce()
    {
        return $this->hasMany(Annonce::class);
    }

    public function commenter()
    {
        return $this->hasMany(Commentaire::class);
    }

    public function signaler()
    {
        return $this->hasMany(Signalement::class);
    }

    // Signalements traités par l'administrateur
    public function signalementsTraites()
    {
        return $this->hasMany(Signalement::class, 'id_admin');
    }

    public function conversation()
    {
        return $this->hasMany(Conversation::class);
    }

    public function message()
    {
        return $this->hasMany(Message::class);
    }

    public function notification_destinataire()
    {
        return $this->hasMany(Notification::class);
    }

    public function notification_auteur()
    {
        return $this->hasMany(Notification::class);
    }
}
