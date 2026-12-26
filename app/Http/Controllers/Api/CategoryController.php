<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequests\CategoryIndexRequest;
use App\Http\Requests\CategoryRequests\StoreCategoryRequest;
use App\Http\Requests\CategoryRequests\UpdateCategoryRequest;
use Illuminate\Http\Request;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;
// use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoryController extends Controller
{
    public function __construct(
        private CategoryService $categoryService
    ) {
        $this->categoryService = $categoryService;
    }

    // To get all categories with pagination and search functionality
    public function index(
        CategoryIndexRequest $request
    ): JsonResponse {
        $categories = $this->categoryService->getCategories(
            $request->validated('search')
        );

        return response()->json([
            'message' => 'Categories retrieved successfully',
            'data' => CategoryResource::collection($categories),
        ], 200);
    }

    // To show a specific category
    public function show(Category $category): JsonResponse
    {
        $this->authorize('view', $category);

        // return new CategoryResource(
        //     $category->loadCount('subcategories')
        // );
        return response()->json([
            'message' => 'Branch retrieved successfully',
            'data' => new CategoryResource($category),
        ], 200);
    }

    // To create a new category
    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $category = $this->categoryService->createCategory(
            $request->validated()
        );

        return response()->json([
            'message' => 'Category created successfully',
            'data' => new CategoryResource($category),
        ], 201);
    }

    // To update a specific category
    public function update(
        UpdateCategoryRequest $request,
        Category $category
    ): JsonResponse {
        $category = $this->categoryService->updateCategory(
            $category,
            $request->validated()
        );

        return response()->json([
            'message' => 'Category updated successfully',
            'data' => new CategoryResource($category),
        ], 200);
    }

    // To activate or deactivate a specific category
    public function toggleActivationStatus(
        Category $category
    ): JsonResponse {
        $this->authorize('toggleActivationStatus', $category);
        $category = $this->categoryService->toggleActivationStatus(
            $category
        );

        return response()->json([
            'message' => $category->is_active
                ? 'Category activated successfully'
                : 'Category deactivated successfully',

            'data' => new CategoryResource($category),
        ], 200);
    }
}
