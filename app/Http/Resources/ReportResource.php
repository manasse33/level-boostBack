<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'period_start' => $this->period_start->toISOString(),
            'period_end' => $this->period_end->toISOString(),
            'metrics' => $this->metrics,
            'recommendations' => $this->recommendations,
            'generated_at' => $this->generated_at->toISOString(),
            'profile' => new ProfileResource($this->whenLoaded('profile')),
        ];
    }
}