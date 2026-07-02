<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MovieResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return parent::toArray($request);
        return [
            'id' => $this->id,
            'movie_title' => $this->movie_title,
            'director' => $this->director,
            'movie_type' => $this->movie_type,
            'release_year' => $this->release_year,
            'description' => $this->description,];
    }
}
