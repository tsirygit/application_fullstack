<?php

namespace App\Http\Resources;

use App\Models\Publication;
use Illuminate\Http\Request;
use App\Http\Resources\PublicationResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class PublicationCollection extends ResourceCollection
{
    public $collection = PublicationResource::class;
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection,
        ];
    }
}
