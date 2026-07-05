<?php

namespace App\Http\Resources;

use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Package
 */
class PackageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'location' => $this->location,
            'duration' => $this->duration,
            'price' => $this->price,
            'image' => $this->imageUrl(),
            'description' => $this->description,
            'highlights' => $this->highlights ?? [],
        ];
    }
}
