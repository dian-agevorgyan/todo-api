<?php

namespace App\Http\Resources;

use App\Models\Task;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Request;

/**
 * Класс элемента ресурса списка задач
 *
 *
 * @class TaskResource
 * @property Task $resource
 */
class TaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->resource->id,
            'title'       => $this->resource->title,
            'description' => $this->resource->description,
            'status'      => $this->resource->status,
            'user_id'     => $this->resource->user_id,
            'created_at'  => $this->resource->created_at,
            'updated_at'  => $this->resource->updated_at,
        ];
    }
}

