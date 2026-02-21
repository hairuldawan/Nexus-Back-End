<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // $this kat bawah ni digunakan untuk 'User' model yang kita tengah proses.
        return [
            // Ambil ID user
            'id' => $this->id,
            
            // Ambil nama user
            'name' => $this->name,
            
            // Ambil email user
            'email' => $this->email,
            
            // Method dari Spatie Roles untuk ambil nama role pertama yang user tu ada.
            // Contoh output: admin, manager, atau employee.
            'role' => $this->getRoleNames()->first(), 
            
            // Ambil ID department user (FK)
            'department_id' => $this->department_id,
            
            'department' => $this->when($this->relationLoaded('department'), function () {
                return new DepartmentResource($this->department);
            }),
        ];
    }
}