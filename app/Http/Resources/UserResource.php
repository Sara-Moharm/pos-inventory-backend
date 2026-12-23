<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            // Personal information
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'phone_number' => $this->phone_number,

            // Avatar URL
            'avatar' => $this->avatar
                ? Storage::disk('public')->url($this->avatar)
                : null,

            // Account status
            'is_active' => $this->is_active,

            // User roles
            'roles' => $this->whenLoaded(
                'roles',
                fn () => $this->roles->pluck('name')
            ),
            
            // Timestamps
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}