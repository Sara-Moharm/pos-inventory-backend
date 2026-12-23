<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BranchResource extends JsonResource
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
            'name' => $this->name,
            'code' => $this->code,

            'address' => [
                'governorate' => $this->governorate,
                'city' => $this->city,
                'area' => $this->area,
                'street' => $this->street,
                'building_number' => $this->building_number,
                'floor_number' => $this->floor_number,
                'landmark' => $this->landmark,
            ],

            'phone_number' => $this->phone_number,
            'is_active' => $this->is_active,
            'users_count' => $this->whenCounted('users'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
