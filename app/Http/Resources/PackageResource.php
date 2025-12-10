<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class PackageResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'type' => $this->type,
            'price' => $this->price,
            'description' => $this->description,
            'features' => $this->features,
            'duration_days' => $this->duration_days,
            'posts_count' => $this->posts_count,
            'stories_count' => $this->stories_count,
            'video_included' => $this->video_included,
            'photo_session_included' => $this->photo_session_included,
            'ad_budget_suggested' => $this->ad_budget_suggested,
            'active' => $this->active,
        ];
    }
}