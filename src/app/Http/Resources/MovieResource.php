<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MovieResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'movie_id'     => $this->movie_id,
            'rating'  => $this->rating,
            'title'        => $this->title,
            'genre'        => $this->genre_primary,
            'release_year' => $this->release_year,
            'language'  => $this->language,
            'users'   => UserResource::collection($this->whenLoaded('users')),
            'reviews' => ReviewResource::collection($this->whenLoaded('reviews')),
        ];
    }
}
