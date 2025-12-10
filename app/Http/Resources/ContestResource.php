<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class ContestResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'type' => $this->type,
            'objective' => $this->objective,
            'rules' => $this->rules,
            'prizes' => $this->prizes,
            'status' => $this->status,
            'started_at' => $this->started_at->toISOString(),
            'ended_at' => $this->ended_at->toISOString(),
            'participation_count' => $this->participation_count,
            'voting_enabled' => $this->voting_enabled,
            'featured' => $this->featured,
            'participants' => ContestParticipantResource::collection($this->whenLoaded('participants')),
        ];
    }
}
