<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nome', 'pais'])]
class Artista extends Model
{
    public function discos(): HasMany
    {
        return $this->hasMany(Disco::class);
    }
}