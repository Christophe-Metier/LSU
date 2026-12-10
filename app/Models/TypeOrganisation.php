<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('type_organisations')]
#[Fillable(['type_organisation_nom'])]
class TypeOrganisation extends Model
{
    /** @return HasMany<Organisation, $this> */
    public function organisations(): HasMany
    {
        return $this->hasMany(Organisation::class);
    }
}
