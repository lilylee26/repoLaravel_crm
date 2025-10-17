<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'    => $this->id,
            'name'  => $this->name,
            'email' => $this->email,
            'roles' => $this->getRoleNames(), // colección de nombres de rol
            'created_at' => $this->created_at?->format('Y-m-d H:i'),
        ];
    }
}
