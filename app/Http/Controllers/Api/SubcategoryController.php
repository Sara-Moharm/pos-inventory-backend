<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\SubcategoryRequests\SubcategoryIndexRequest;
use App\Http\Requests\SubcategoryRequests\StoreSubcategoryRequest;
use App\Http\Requests\SubcategoryRequests\UpdateSubcategoryRequest;
use App\Http\Resources\SubcategoryResource;
use App\Models\Subcategory;
use App\Services\SubcategoryService;
use Illuminate\Http\JsonResponse;

class SubcategoryController extends Controller
{
    public function __construct(
        private SubcategoryService $subcategoryService
    ) {
        $this->subcategoryService = $subcategoryService;
    }

    // To get all subcategories with pagination and search functionality
    public function index(
        SubcategoryIndexRequest $request
    ): JsonResponse  {
        $subcategories = $this->subcategoryService->getSubcategories(
            $request->validated()
        );

        return response()->json([
            'message' => 'subCategories retrieved successfully',
            'data' => SubcategoryResource::collection($subcategories),
        ], 200);
    }

    // To show a specific subCategory
    public function show(Subcategory $subcategory): JsonResponse
    {
        $this->authorize('view', $subcategory);

        return response()->json([
            'message' => 'Subcategory retrieved successfully',
            'data' => new SubcategoryResource($subcategory->load('category')),
        ], 200);
    }

    // To create a new subcategory
    public function store(
        StoreSubcategoryRequest $request
    ): JsonResponse {
        $subcategory = $this->subcategoryService->createSubcategory(
            $request->validated()
        );

        return response()->json([
            'message' => 'Subcategory created successfully',
            'data' => new SubcategoryResource($subcategory),
        ], 201);
    }

    // To update a specific subcategory
    public function update(
        UpdateSubcategoryRequest $request,
        Subcategory $subcategory
    ): JsonResponse {
        $subcategory = $this->subcategoryService->updateSubcategory(
            $subcategory,
            $request->validated()
        );

        return response()->json([
            'message' => 'Subcategory updated successfully',
            'data' => new SubcategoryResource($subcategory),
        ]);
    }

    // To activate or deactivate a specific subcategory
    public function toggleActivationStatus(
        Subcategory $subcategory
    ): JsonResponse {
        $this->authorize('toggleActivationStatus', $subcategory);

        $subcategory = $this->subcategoryService->toggleActivationStatus(
            $subcategory
        );

        return response()->json([
            'message' => $subcategory->is_active
                ? 'Subcategory activated successfully'
                : 'Subcategory deactivated successfully',
            'data' => new SubcategoryResource($subcategory),
        ]);
    }
}
