<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Conseil extends Model
{
    use HasFactory;

    protected $fillable = [
        'contenu',
        'user_id',
        'plante_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plante(): BelongsTo
    {
        return $this->belongsTo(Plante::class);
    }
}
