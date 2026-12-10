<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('organisations')]
#[Fillable(['organisation_nom', 'organisation_telephone', 'type_organisation_id', 'user_id'])]
class Organisation extends Model
{
    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** est @return BelongsTo<TypeOrganisation, $this> */
    public function typeOrganisation(): BelongsTo
    {
        return $this->belongsTo(TypeOrganisation::class);
    }

    /** reside @return HasMany<Adresse, $this> */
    public function adresses(): HasMany
    {
        return $this->hasMany(Adresse::class);
    }
}
