<?php

namespace App\Models;

use App\Models\User;
use App\Models\Publication;
use App\Models\CommentaireReponses;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Commentaire extends Model
{
    protected $fillable = [
        'user_id',
        'publication_id',
        'commentaire',

    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function publication(): BelongsTo
    {
        return $this->belongsTo(Publication::class);
    }

    public function reponse(): HasMany
    {
        return $this->hasMany(CommentaireReponses::class, 'commentaire_id');
    }
}
