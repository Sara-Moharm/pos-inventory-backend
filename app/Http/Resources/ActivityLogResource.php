<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ActivityLogResource extends JsonResource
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
            'description' => $this->description,
            'event' => $this->event,

            'causer' => $this->whenLoaded('causer', function () {
                if (! $this->causer instanceof User) {
                    return null;
                }

                return [
                    'id' => $this->causer->id,
                    'full_name' => $this->causer->full_name,
                    'avatar' => $this->causer->avatar
                        ? asset('storage/' . $this->causer->avatar)
                        : null,
                ];
            }),

            'subject' => [
                'type' => $this->subject_type
                    ? class_basename($this->subject_type)
                    : null,
                'id' => $this->subject_id,
            ],

            'properties' => $this->properties?->toArray() ?? [],

            'created_at' => $this->created_at,
        ];
    }
}
