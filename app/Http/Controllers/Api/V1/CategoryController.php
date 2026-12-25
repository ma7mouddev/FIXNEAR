<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Routing\Controller;

class CategoryController extends Controller
{
    public function __invoke()
    {
        return response()->json([
            'data' => CategoryResource::collection(
                Category::orderBy('id')->get()
            ),
        ]);
    }
}
