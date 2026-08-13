<?php

namespace App\Http\Resources;

use App\Models\Coache;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CoacheResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $count = Coache::count();
        return [

            'id'         =>     $this->id,
            'name'      =>     $this->name,
            'position'   =>     $this->position,
            'image'      =>     $this->image,
            'experience'      =>     $this->experience,
            'headCoeach'      =>     $this->headCoeach,
            'biography'      =>     $this->biography,
            'count'         => $count,
        ];
    }
}
