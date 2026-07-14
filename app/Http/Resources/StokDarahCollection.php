<?php

namespace App\Http\Resources;

use App\Http\Resources\Api\StokDarahResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class StokDarahCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'success' => true,
            'data' => StokDarahResource::collection($this->collection),
        ];
    }
}
