<?php

namespace App\Policies;

use App\Models\CommentaireReponses;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CommentaireReponsesPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, CommentaireReponses $commentaireReponses): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, CommentaireReponses $commentaireReponses): bool
    {
        return $user->id === $commentaireReponses->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, CommentaireReponses $commentaireReponses): bool
    {
        return $user->id === $commentaireReponses->user_id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, CommentaireReponses $commentaireReponses): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, CommentaireReponses $commentaireReponses): bool
    {
        return false;
    }
}
