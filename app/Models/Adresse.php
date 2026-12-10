<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('adresses')]
#[Fillable([
    'adresse_numero', 'adresse_rue', 'adresse_complement', 'adresse_code_postal',
    'adresse_ville', 'adresse_pays', 'adresse_latitude', 'adresse_longitude',
    'organisation_id', 'particulier_id',
])]
class Adresse extends Model
{
    /** @return BelongsTo<Organisation, $this> */
    public function organisation(): BelongsTo
    {
        return $this->belongsTo(Organisation::class);
    }

    /** @return BelongsTo<Particulier, $this> */
    public function particulier(): BelongsTo
    {
        return $this->belongsTo(Particulier::class);
    }
}
