<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductUnitRequests\ProductUnitIndexRequest;
use App\Http\Requests\ProductUnitRequests\StoreProductUnitRequest;
use App\Http\Requests\ProductUnitRequests\UpdateProductUnitRequest;
use App\Http\Resources\ProductUnitResource;
use App\Models\Product;
use App\Models\ProductUnit;
use App\Services\ProductUnitService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductUnitController extends Controller
{
    public function __construct(
        protected ProductUnitService $productUnitService
    ) {
        $this->productUnitService = $productUnitService;
    }

    // Get all units of a product
    public function index(
        ProductUnitIndexRequest $request,
        Product $product
    ) {
        $productUnits = $this->productUnitService->getProductUnits(
            $product,
            $request->validated()
        );

        return response()->json([
            'message' => 'Product units retrieved successfully',
            'data' => ProductUnitResource::collection($productUnits),
        ], 200);
    }

    // Show a product units
    public function show(
        Product $product,
        ProductUnit $productUnit
    ): ProductUnitResource {
        $this->authorize('view', $productUnit);

        $this->ensureProductUnitBelongsToProduct($product, $productUnit);

        return response()->json([
            'message' => 'Product Units retrieved successfully',
            'data' => new ProductUnitResource($productUnit->load(['unit', 'product']))
        ], 200);
    }

    // To create a new unit for a product
      public function store(
        StoreProductUnitRequest $request,
        Product $product
    ): JsonResponse {
        $productUnit = $this->productUnitService->createProductUnit(
            $product,
            $request->validated()
        );

        return response()->json([
            'message' => 'Product unit created successfully',
            'data' => new ProductUnitResource(
                $productUnit->load(['unit', 'product'])
            ),
        ], 201);
    }

    // To update a unit for a product except the base unit
    public function update(
        UpdateProductUnitRequest $request,
        Product $product,
        ProductUnit $productUnit
    ): JsonResponse {
        $this->ensureProductUnitBelongsToProduct($product, $productUnit);

        $productUnit = $this->productUnitService->updateProductUnit(
            $productUnit,
            $request->validated()
        );

        return response()->json([
            'message' => 'Product unit updated successfully',
            'data' => new ProductUnitResource(
                $productUnit->load(['unit', 'product'])
            ),
        ]);
    }

    // To delete a unit that belongs to a product except the base unit
    public function destroy(
        Product $product,
        ProductUnit $productUnit
    ): JsonResponse {
        $this->authorize('delete', $productUnit);

        $this->ensureProductUnitBelongsToProduct($product, $productUnit);

        $this->productUnitService->deleteProductUnit($productUnit);

        return response()->json([
            'message' => 'Product unit deleted successfully',
        ]);
    }

    private function ensureProductUnitBelongsToProduct(
        Product $product,
        ProductUnit $productUnit
    ): void {
        abort_unless(
            $productUnit->product_id === $product->id,
            404
        );
    }
}
