<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['artista_id', 'titulo', 'genero', 'duracao_minutos', 'data_lancamento', 'descricao'])]
class Disco extends Model
{
    protected function casts(): array
    {
        return ['data_lancamento' => 'date'];
    }

    public function artista(): BelongsTo
    {
        return $this->belongsTo(Artista::class);
    }
}
