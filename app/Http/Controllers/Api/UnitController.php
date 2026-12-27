<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\UnitRequests\UnitIndexRequest;
use App\Http\Requests\UnitRequests\StoreUnitRequest;
use App\Http\Requests\UnitRequests\UpdateUnitRequest;
use App\Http\Resources\UnitResource;
use App\Models\Unit;
use App\Services\UnitService;
use Illuminate\Http\JsonResponse;

class UnitController extends Controller
{
    public function __construct(
        private UnitService $unitService
    ) {
        $this->unitService = $unitService;
    }

    // To get all units with search functionality
     public function index(
        UnitIndexRequest $request
    ): JsonResponse {
        $units = $this->unitService->getUnits(
            $request->validated()
        );

        return response()->json([
            'message' => 'Units retrieved successfully',
            'data' => UnitResource::collection($units),
        ], 200);
    }

    // To show a specific unit
    public function show(Unit $unit): JsonResponse
    {
        $this->authorize('view', $unit);

        return response()->json([
            'message' => 'Unit retrieved successfully',
            'data' => new UnitResource($unit),
        ], 200);
    }

    // To create a new unit
    public function store(StoreUnitRequest $request): JsonResponse
    {
        $unit = $this->unitService->createUnit(
            $request->validated()
        );

        return response()->json([
            'message' => 'Unit created successfully',
            'data' => new UnitResource($unit),
        ], 201);
    }

    // To update a specific unit
    public function update(
        UpdateUnitRequest $request,
        Unit $unit
    ): JsonResponse {
        $unit = $this->unitService->updateUnit(
            $unit,
            $request->validated()
        );

        return response()->json([
            'message' => 'Unit updated successfully',
            'data' => new UnitResource($unit),
        ]);
    }

    // To activate or deactivate a unit
    public function toggleActivationStatus(Unit $unit): JsonResponse
    {
        $this->authorize('toggleActivationStatus', $unit);

        $unit = $this->unitService->toggleActivationStatus($unit);

        return response()->json([
            'message' => $unit->is_active
                ? 'Unit activated successfully'
                : 'Unit deactivated successfully',
            'data' => new UnitResource($unit),
        ]);
    }
}
