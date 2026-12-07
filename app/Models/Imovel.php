<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('imoveis')]
#[Fillable(['concelho_id', 'titulo', 'finalidade', 'tipologia', 'preco', 'area', 'data_publicacao', 'descricao'])]
class Imovel extends Model
{
    protected function casts(): array
    {
        return ['data_publicacao' => 'date'];
    }

    public function concelho(): BelongsTo
    {
        return $this->belongsTo(Concelho::class);
    }
}
