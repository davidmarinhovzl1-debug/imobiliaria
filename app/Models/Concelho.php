<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nome', 'distrito'])]
class Concelho extends Model
{
    public function imoveis(): HasMany
    {
        return $this->hasMany(Imovel::class);
    }
}
