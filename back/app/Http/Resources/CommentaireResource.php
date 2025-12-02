<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use App\Models\CommentaireReponses;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\CommentaireReponsesResource;

class CommentaireResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'publication_id' => $this->publication_id,
            'commentaire' => $this->commentaire,
            'created_at' => $this->created_at->format('d M Y H:i:s'),
            'updated_at' => $this->updated_at->format('d M Y H:i:s'),
            'user' => [
                'name' => $this->user->name,
            ],
            'reponse' => CommentaireReponsesResource::collection($this->reponse),
        ];
    }
}
