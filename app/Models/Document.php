<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'title',
        'description',
        'file_name',
        'file_path',
        'file_type',
        'file_size',
        'category_id',
        'department_id',
        'uploaded_by',
        'access_level',
        'download_count'
    ];

    // Check Sape upload document ni?

    public function uploader() {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    // Check document ni daepartment mana?
    public function department() {
        return $this->belongsTo(Department::class);
    }

    // Check document ni kategoi mana?
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
