<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * USER du MCD. Héritage XT : un utilisateur est soit un particulier,
 * soit une organisation, soit un administrateur.
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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
        ];
    }

    /** @return HasOne<Particulier, $this> */
    public function particulier(): HasOne
    {
        return $this->hasOne(Particulier::class);
    }

    /** @return HasOne<Organisation, $this> */
    public function organisation(): HasOne
    {
        return $this->hasOne(Organisation::class);
    }

    /** @return HasOne<Administrateur, $this> */
    public function administrateur(): HasOne
    {
        return $this->hasOne(Administrateur::class);
    }

    /**
     * Le type de compte : 'particulier', 'organisation', 'administrateur' ou null.
     */
    public function role(): ?string
    {
        return match (true) {
            $this->administrateur()->exists() => 'administrateur',
            $this->organisation()->exists() => 'organisation',
            $this->particulier()->exists() => 'particulier',
            default => null,
        };
    }
}
