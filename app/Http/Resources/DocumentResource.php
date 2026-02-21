<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DocumentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            // Data dokumen
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,

            // Maklumat fail
            'file_name' => $this->file_name,
            'file_type' => $this->file_type,
            'file_size' => $this->file_size,

            // Level akses 
            'access_level' => $this->access_level,

            // berapa banyak kali dokumen telah dimuat turun
            'download_count' => $this->download_count,

            // ID uploader (FK)
            'uploaded_by' => $this->uploaded_by,

            // RELATIONSHIPS 
            'uploader' => $this->when($this->relationLoaded('uploader'), function () {
                return new UserResource($this->uploader);
            }),

            'department' => $this->when($this->relationLoaded('department'), function () {
                return new DepartmentResource($this->department);
            }),

            'category' => $this->when($this->relationLoaded('category'), function () {
                return new CategoryResource($this->category);
            }),

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
