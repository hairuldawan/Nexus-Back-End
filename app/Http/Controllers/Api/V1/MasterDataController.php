<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Category;
use Illuminate\Http\Request;

class MasterDataController extends Controller
{

    //get all department

    public function departments() {
    $departments = Department::all();
    return response()->json($departments, 200);
    }

    //get all categories
    public function categories()
    {
        $categories = Category::all();
        return response()->json($categories, 200);
    }
    
}
