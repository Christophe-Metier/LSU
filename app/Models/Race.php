<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('races')]
#[Fillable([
    'race_nom', 'race_espece', 'race_description', 'race_image', 'race_type_poil', 'race_origine', 'race_gabarit',
    'race_forme_tete', 'race_poids_f', 'race_poids_m', 'race_taille_f', 'race_taille_m', 'race_autres_noms',
])]
class Race extends Model
{
    /** RACE 0,n — possede — 1,1 ANIMAL @return HasMany<Animal, $this> */
    public function animals(): HasMany
    {
        return $this->hasMany(Animal::class);
    }
}
