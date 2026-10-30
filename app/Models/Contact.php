<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['name', 'gender', 'user_id', 'phone', 'address'])]
class Contact extends Model
{
    /**
     * Obtiene el usuario al que pertenece el contacto.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}