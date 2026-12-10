<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plante extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
        'exposition',
        'frequence_arrosage',
        'user_id',
        'type_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(Type::class);
    }

    public function conseils(): HasMany
    {
        return $this->hasMany(Conseil::class);
    }
}
