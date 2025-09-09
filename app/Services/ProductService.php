<?php

namespace App\Services;

use App\Models\product;
use App\Traits\UploadTrait;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\ProductCreateRequest;
use Illuminate\Http\Request;
use App\Contracts\Repositories\ProductRepository;
use App\Http\Requests\ProductUpdateRequest;

class ProductService
{
    Use UploadTrait;

    private ProductRepository $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }
    public function store(ProductCreateRequest $request)
    {
        if (!Auth::check() || !Auth::user()->hasRole('admin')) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized, only admin can access this page'
            ], 403);
        }
        $validate = $request->validated();
        if (product::where('name', $validate ['name'])->exists()) {
            throw new \Exception('Product Already exists');
        }

        if ($request->hasFile('image')) {
            $validate['image'] = $this->upload('products', $request->file('image'));
        }

        return $this->productRepository->store($validate);
    }
    public function update(ProductUpdateRequest $request, $id)
    {
        if (!Auth::check() || !Auth::user()->hasRole('admin')) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized, only admin can access this page'
            ], 403);
        }
        $product = $this->productRepository->find($id);
        if (!$product) {
            throw new \Exception('Product Not Found');
        }

        $validate = $request->validated();

        if (isset($validate['name']) && product::where('name', $validate['name'])->where('id', '!=', $id)->exists()) {
            throw new \Exception('Product Already exists');
        }

        if ($request->hasFile('image')) {
            if ($product->image) {
                $this->remove($product->image);
            }
            $validate['image'] = $this->upload('products', $request->file('image'));
        }

        return $this->productRepository->update($id, $validate);
    }

}
