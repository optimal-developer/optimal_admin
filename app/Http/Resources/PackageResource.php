<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PackageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'isbn_program_id' => $this->isbn_program_id,
            'category_id' => $this->category_id,
            'package_type_id' => $this->package_type_id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'is_active' => $this->is_active,
            'form_fields' => $this->form_fields,
            'form_class_name'=>$this->form_class_name,
            // You can also include relationships here if needed, e.g.:
            // 'program' => new IsbnProgramResource($this->whenLoaded('program')),
        ];
    }
}
