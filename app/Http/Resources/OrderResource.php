<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class OrderResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'order_number' => $this->order_number,
            'total_amount' => $this->total_amount,
            'discount_amount' => $this->discount_amount,
            'payment_status' => $this->payment_status,
            'payment_method' => $this->payment_method,
            'status' => $this->status,
            'notes' => $this->notes,
            'started_at' => $this->started_at?->toISOString(),
            'completed_at' => $this->completed_at?->toISOString(),
            'user' => new UserResource($this->whenLoaded('user')),
            'profile' => new ProfileResource($this->whenLoaded('profile')),
            'package' => new PackageResource($this->whenLoaded('package')),
            'deliverables' => DeliverableResource::collection($this->whenLoaded('deliverables')),
            'reports' => ReportResource::collection($this->whenLoaded('reports')),
            'created_at' => $this->created_at->toISOString(),
        ];
    }
}