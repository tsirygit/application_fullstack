<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommentaireReponses extends Model
{
    protected $fillable = [
        'user_id',
        'commentaire_id',
        'commentaire_reponses'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function commentaire(): BelongsTo
    {
        return $this->belongsTo(Commentaire::class);
    }
}
