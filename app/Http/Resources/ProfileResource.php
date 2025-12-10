<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class ProfileResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'category' => $this->category,
            'logo' => $this->logo,
            'cover_image' => $this->cover_image,
            'website' => $this->website,
            'social_links' => $this->social_links,
            'featured' => $this->featured,
            'status' => $this->status,
            'views_count' => $this->views_count,
            'rating' => $this->rating,
            'user' => new UserResource($this->whenLoaded('user')),
            'posts' => PostResource::collection($this->whenLoaded('posts')),
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}
