<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nombre', 'apellidos', 'nacionalidad', 'fecha_nacimiento'])]
class Autor extends Model
{
    protected $table = 'autor';

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
        ];
    }

    public function libros(): HasMany
    {
        return $this->hasMany(Libro::class, 'autor_id');
    }
}
