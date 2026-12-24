<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\SupplierRequests\SupplierIndexRequest;
use App\Http\Requests\SupplierRequests\StoreSupplierRequest;
use App\Http\Requests\SupplierRequests\UpdateSupplierRequest;
use App\Http\Resources\SupplierResource;
use App\Services\SupplierService;
use App\Models\Supplier;

class SupplierController extends Controller
{
    public function __construct(
        private SupplierService $supplierService
    ) {
        $this->supplierService = $supplierService;
    }

    // To get all suppliers with pagination and search functionality
    public function index(SupplierIndexRequest $request)
    {
        $suppliers = $this->supplierService->getSuppliers(
            $request->validated()
        );

        return response()->json([
            'message' => 'Suppliers retrieved successfully',
            'data' => SupplierResource::collection($suppliers),
        ], 200);
    }

    // To show a specific supplier
    public function show(Supplier $supplier)
    {
        $this->authorize('view', $supplier);

        return response()->json([
            'message' => 'Supplier retrieved successfully',
            'data' => new SupplierResource($supplier),
        ], 200);
    }

    // To create a new supplier
    public function store(StoreSupplierRequest $request)
    {
        $supplier = $this->supplierService->createSupplier(
            $request->validated()
        );

        return response()->json([
            'message' => 'Supplier created successfully',
            'data' =>new SupplierResource($supplier),
        ], 201);
    }
    // To update a specific supplier
    public function update(
        UpdateSupplierRequest $request,
        Supplier $supplier
    ) {
        $supplier = $this->supplierService->updateSupplier(
            $supplier,
            $request->validated()
        );

        return response()->json([
            'message' => 'Supplier updated successfully',
            'data' => new SupplierResource($supplier),
        ], 200);
    }
    // To trash a specific supplier
     public function destroy(Supplier $supplier)
    {
        $this->authorize('delete', $supplier);

        $this->supplierService->deleteSupplier($supplier);

        return response()->json([
            'message' => 'Supplier moved to trash successfully.',
        ], 200);
    }

    // To get trashed suppliers
    public function trashed(SupplierIndexRequest $request)
    {
        $suppliers = $this->supplierService->getTrashedSuppliers(
            $request->validated()
        );

         return response()->json([
            'message' => 'Trashed suppliers retrieved successfully',
            'data' => SupplierResource::collection($suppliers),
        ], 200);
    }
    // To restore a specific supplier from trash
    public function restore(int $supplierId)
    {
        $supplier = Supplier::onlyTrashed()->findOrFail($supplierId);

        $this->authorize('restore', $supplier);

        $restoredSupplier = $this->supplierService->restoreSupplier($supplier);

        return response()->json([
            'message' => 'Supplier restored successfully.',
            'data' => new SupplierResource($restoredSupplier),
        ], 200);
    }
    // To permanently delete a specific supplier
    public function forceDelete(int $supplierId)
    {
        $supplier = Supplier::onlyTrashed()->findOrFail($supplierId);

        $this->authorize('forceDelete', $supplier);

        $this->supplierService->forceDeleteSupplier($supplier);

        return response()->json([
            'message' => 'Supplier permanently deleted successfully.',
        ], 200);
    }
    // To toggle the activation status of a specific supplier
    public function toggleActivationStatus(Supplier $supplier)
    {
        $this->authorize('toggleActivationStatus', $supplier);

        $supplier = $this->supplierService->toggleActivationStatus(
            $supplier
        );

        return response()->json([
            'message' => 'Supplier activation status updated successfully.',
            'data' => new SupplierResource($supplier),
        ], 200);
    }
}
