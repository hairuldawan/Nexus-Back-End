<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'document_categories';
    protected $fillable = ['title', 'description'];

    public function documents() {
        return $this->hasMany(Document::class);
    }
}
