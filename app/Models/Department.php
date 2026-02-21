<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    
    protected $fillable = ['name'];

    // Department ada ramai user
    public function users() {
        return $this->hasMany(User::class);
    }

    // Department ada ramai document
    public function documents() {
        return $this->hasMany(Document::class);
    }

}
