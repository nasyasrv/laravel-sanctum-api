<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Services\ProductService;
use App\Http\Controllers\Controller;
use App\Contracts\Repositories\ProductRepository;
use App\Http\Requests\ProductCreateRequest;
use auth;

class ProductController extends Controller
{
    Private ProductRepository $productRepository;
    Private ProductService $productService;

    public function __construct(
        ProductRepository $productRepository,
        ProductService $productService
    )
    {
        $this->productRepository = $productRepository;
        $this->productService = $productService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $product = $this->productRepository->get();
            return response()->json([
                'status' => 'true',
                'messages' => 'load data',
                'data' => $product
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
    public function store(ProductCreateRequest $request)
    {
        try {
            $data = $this->productService->store($request);
            if ($data instanceof \Illuminate\Http\JsonResponse) {
                return $data;
            }
            $product = $this->productRepository->store($data);
            return response()->json([
                'status' => true,
                'message' => 'Product Created Successfully',
                'data' => $product
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'error',
                'data' => $e->getMessage()
            ], 500);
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
