<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class PostResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'title' => $this->title,
            'content' => $this->content,
            'media' => $this->media,
            'status' => $this->status,
            'platform' => $this->platform,
            'published_at' => $this->published_at?->toISOString(),
            'scheduled_at' => $this->scheduled_at?->toISOString(),
            'metrics' => [
                'views' => $this->views_count,
                'likes' => $this->likes_count,
                'shares' => $this->shares_count,
                'engagement_rate' => $this->views_count > 0 
                    ? round((($this->likes_count + $this->shares_count) / $this->views_count) * 100, 2) 
                    : 0,
            ],
            'profile' => new ProfileResource($this->whenLoaded('profile')),
            'created_at' => $this->created_at->toISOString(),
        ];
    }
}