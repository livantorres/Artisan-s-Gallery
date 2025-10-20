<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'featured_image' => $this->featured_image ? asset('storage/' . $this->featured_image) : null,
            'gallery_images' => collect($this->gallery_images)->map(fn($image) => asset('storage/' . $image))->toArray(),
            'category' => $this->category,
            'project_url' => $this->project_url,
            'is_published' => $this->is_published,
            'view_count' => $this->view_count,
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'username' => $this->user->username,
                'avatar' => $this->user->avatar ? asset('storage/' . $this->user->avatar) : null,
            ],
            'urls' => [
                'public' => $this->public_url,
                'api' => route('api.v1.projects.show', $this->id),
            ],
        ];
    }
}