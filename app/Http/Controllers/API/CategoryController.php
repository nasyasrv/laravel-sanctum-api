<?php

namespace App\Http\Controllers\API;
use App\Services\CategoryService;
use App\Http\Controllers\Controller;
use App\Contracts\Repositories\CategoryRepository;
use App\Http\Requests\categoryCreateRequest;
use App\Http\Requests\categoryUpdateRequest;
use App\Http\Resources\CategoryResource;

class CategoryController extends Controller
{
    private CategoryRepository $categoryRepository;
    private CategoryService $categoryService;


    public function __construct(
        CategoryRepository $categoryRepository,
        CategoryService $categoryService
    ) {
        $this->categoryRepository = $categoryRepository;
        $this->categoryService = $categoryService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $category = $this->categoryRepository->get();
            return response()->json([
                'status' => 'true',
                'messages' => 'load data',
                'data' => $category
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'false',
                'messages' => 'error',
                'data' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(categoryCreateRequest $request)
    {
        try {
            $data = $this->categoryService->store($request);
            if ($data instanceof \Illuminate\Http\JsonResponse) {
                return $data;
            }
            // memastikan bahwa kalau service sudah membuat response JSON
            $category = $this->categoryRepository->store($data['categories']);

            return response()->json([
                'status' => true,
                'messages' => 'Store data is Success',
                'data' => new CategoryResource($category)
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'messages' => $e->getMessage(),
            ], 403);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(categoryUpdateRequest $request, $id)
    {
        try {
            $oldData = $this->categoryRepository->find($id);
            $data = $this->categoryService->update($request, $oldData);
            $category = $this->categoryRepository->update($id, $data['categories']);

            return response()->json([
                'status' => 'true',
                'messages' => 'Update data Success',
                'data' => $data['categories']
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'false',
                'messages' => 'update failed',
                'data' => $e->getMessage()
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $this->categoryRepository->find($id);
            $this->categoryRepository->destroy($id);

            return response()->json([
                'status' => 'true',
                'messages' => 'Data deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'false',
                'messages' => 'Failed to delete data',
                'data' => $e->getMessage()
            ]);
        }
    }
}
