<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContactResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'         =>     $this->id,
            'phone'      =>     $this->phone,
            'whatsapp'   =>     $this->whatsapp,
            'email'      =>     $this->email,
            'address'      =>     $this->address,
            'working_hours'      =>     $this->working_hours,
            'ladias_hours'      =>     $this->ladias_hours,
        ];
    }
}
