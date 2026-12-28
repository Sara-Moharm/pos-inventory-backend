<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\ProductRequests\ProductIndexRequest;
use App\Http\Requests\ProductRequests\StoreProductRequest;
use App\Http\Requests\ProductRequests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $productService
    ) {
        $this->productService = $productService;
    }

    // Get all products with search and filters
    public function index(ProductIndexRequest $request)
    {
        $products = $this->productService->getProducts(
            $request->validated()
        );

        return response()->json([
            'message' => 'Products retrieved successfully',
            'data' => ProductResource::collection($products),
        ], 200);
    }

    // To show a product
    public function show(Product $product)
    {
        $this->authorize('view', $product);

        $product->load(['subcategory', 'baseUnit']);

        return response()->json([
            'message' => 'Product retrieved successfully',
            'data' => new ProductResource($product),
        ], 200);
    }
    // TO create a new product
    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = $this->productService->createProduct(
            $request->validated()
        );

        return response()->json([
            'message' => 'Product created successfully',
            'data' => new ProductResource($product),
        ], 201);
    }


    public function update(
        UpdateProductRequest $request,
        Product $product
    ): JsonResponse {
        $product = $this->productService->updateProduct(
            $product,
            $request->validated()
        );

        return response()->json([
            'message' => 'Product updated successfully',
            'data' => new ProductResource($product),
        ]);
    }

    public function toggleActivationStatus(Product $product): JsonResponse
    {
        $this->authorize('toggleActivationStatus', $product);

        $product = $this->productService->toggleActivationStatus($product);

        return response()->json([
            'message' => 'Product status updated successfully',
            'data' => new ProductResource($product),
        ]);
    }
}
