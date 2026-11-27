<?php

namespace App\Http\Resources\Admin;


use App\Http\Resources\Admin\PageSectionResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PublicPageResource extends JsonResource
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
            'title' => $this->title,
            'slug' => $this->slug,
            'sections' => PageSectionResource::collection($this->whenLoaded('sections')),
        ];
    }
}
