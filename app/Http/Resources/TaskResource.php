<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'priority' => $this->priority?->value ?? $this->priority,
            'status' => $this->status?->value ?? $this->status,
            'due_date' => $this->due_date ? $this->due_date->format('Y-m-d') : null,
            'assigned_to' => $this->assigned_to,
            'assignee' => [
                'id' => $this->user->id ?? null,
                'name' => $this->user->name ?? null,
            ],
            'ai_summary' => $this->ai_summary,
            'ai_priority' => $this->ai_priority?->value ?? $this->ai_priority,
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}
