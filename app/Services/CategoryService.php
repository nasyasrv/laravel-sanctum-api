<?php

namespace App\Services;

use App\Models\category;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\categoryCreateRequest;
use App\Http\Requests\categoryUpdateRequest;
use App\Contracts\Repositories\CategoryRepository;

class CategoryService
{
    private CategoryRepository $categoryRepository;

    public function __construct(CategoryRepository $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    public function store(categoryCreateRequest $request)
    {
        if (!Auth::check() || !Auth::user()->hasRole('admin')) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized, only admin can access this resource'
            ], 403);
        }

        $validate = $request->validated();

        if (category::where('name', $validate['name'])->exists()) {
            throw new \Exception('Category already exists');
        }

        return [
            'categories' => [
                'name' => $validate['name']
            ],
        ];
    }

    public function update(categoryUpdateRequest $request)
    {
        if (!Auth::check() || !Auth::user()->hasRole('admin')) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized, only admin can access this resource'
            ], 403);
        }
        $validate = $request->validated();

        $dataCategoryUpdate = [
            'name' => $validate['name']
        ];

        return [
            'categories' => $dataCategoryUpdate,
        ];
    }
}
