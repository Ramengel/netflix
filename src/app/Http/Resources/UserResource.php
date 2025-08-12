<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->user_id,
            'name' => "{$this->first_name} {$this->last_name}",
            'email' => $this->email,
            'age' => $this->age,
            'gender' => $this->gender,
            'location' => [
                'country' => $this->country,
                'state' => $this->state_province,
                'city' => $this->city,
            ],
            'subscription_plan' => $this->subscription_plan,

            'movies' => MovieResource::collection($this->whenLoaded('movies')),
        ];
    }
}
