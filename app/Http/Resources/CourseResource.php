<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'course_name' => $this->course_name,
            'course_code' => $this->course_code,
            'description' => $this->description,
            'duration' => $this->duration,
            'fee' => $this->fee,
            'difficulty' => $this->difficulty,
            'is_active' => $this->is_active,
        ];
    }
}