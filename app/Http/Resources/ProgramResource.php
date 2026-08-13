<?php

namespace App\Http\Resources;

use App\Http\Resources\ProgramImageResource;
use App\Models\program;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProgramResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $count = program::count();
        return [
            'id' => $this->id,
            'name' => $this->name,
            'category' => $this->category,
            'photos' => ProgramImageResource::collection(
                $this->whenLoaded('images')
            ),
            'count' => $count,
        ];
    }
}
