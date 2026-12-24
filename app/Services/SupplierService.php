<?php

namespace App\Services;

use App\Models\Supplier;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;

class SupplierService
{
    /**
     * Get all suppliers with optional name, phone_number, email, tax_number, supplier_type, is_active search.
     */
    public function getSuppliers(array $filters = []): LengthAwarePaginator
    {
        return $this->applySupplierFilters(Supplier::query(), $filters)
            ->latest()
            ->paginate(15)
            ->withQueryString();
    }

    /**
     * Helper method to filter suppliers
     */

    private function applySupplierFilters(
        Builder $query,
        array $filters
    ): Builder {
        return $query
            ->when(
                filled($filters['search'] ?? null),
                function ($query) use ($filters) {
                    $search = $filters['search'];

                    $query->where(function ($query) use ($search) {
                        $query->where('name', 'like', "%{$search}%")
                            ->orWhere('phone_number', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('tax_number', 'like', "%{$search}%");
                    });
                }
            )
            ->when(
                filled($filters['supplier_type'] ?? null),
                fn ($query) => $query->where(
                    'supplier_type',
                    $filters['supplier_type']
                )
            )
            ->when(
                array_key_exists('is_active', $filters)
                    && $filters['is_active'] !== null,
                fn ($query) => $query->where(
                    'is_active',
                    $filters['is_active']
                )
            );
    }

    /**
     * Create a new supplier 
     */
    public function createSupplier(array $data): Supplier
    {
        return DB::transaction(function () use ($data) {
            $supplier = Supplier::create($data);

            $this->logActivity(
                $supplier,
                'Created supplier'
            );

            return $supplier;
        });
    }

    /**
     * Update an existing supplier.
     */
    public function updateSupplier(
        Supplier $supplier,
        array $data
    ): Supplier {

        return DB::transaction(function () use ($supplier, $data) {

            $oldValues = $supplier->only(array_keys($data));

            $supplier->fill($data);

            if (!$supplier->isDirty()) {
                return $supplier;
            }

            $newValues = $supplier->getDirty();

            $supplier->save();

            $this->logActivity(
                $supplier,
                'Updated supplier',
                [
                    'old_values' => $oldValues,
                    'new_values' => $newValues,
                ]
            );

            return $supplier->refresh();
        });
    }

    /**
     * Soft delete a supplier.
     */
    public function deleteSupplier(Supplier $supplier): void
    {
        DB::transaction(function () use ($supplier) {

            $this->logActivity(
                $supplier,
                'Deleted supplier'
            );

            $supplier->delete();
        });
    }

    /**
     * Get trashed suppliers
     */

    public function getTrashedSuppliers(array $filters = []): LengthAwarePaginator
    {
        return $this->applySupplierFilters(Supplier::onlyTrashed(), $filters)
            ->latest()
            ->paginate(15)
            ->withQueryString();
    }

    /**
     * Restore a soft-deleted supplier.
     */
    public function restoreSupplier(Supplier $supplier): Supplier
    {
        return DB::transaction(function () use ($supplier) {

            $supplier->restore();

            $this->logActivity(
                $supplier,
                'Restored supplier'
            );

            return $supplier->refresh();
        });
    }

    /**
     * Permanently delete a supplier.
     */
    public function forceDeleteSupplier(Supplier $supplier): void
    {
        DB::transaction(function () use ($supplier) {

            $this->logActivity(
                $supplier,
                'Permanently deleted supplier'
            );

            $supplier->forceDelete();
        });
    }

    /**
     * Toggle supplier activation status.
     */
    public function toggleActivationStatus(
        Supplier $supplier
    ): Supplier {

        return DB::transaction(function () use ($supplier) {


            $supplier->is_active = !$supplier->is_active;
            $supplier->save();

            $this->logActivity(
                $supplier,
                $supplier->is_active
                    ? 'Activated supplier'
                    : 'Deactivated supplier',
                [
                    'is_active' => $supplier->is_active,
                ]
            );

            return $supplier->refresh();
        });
    }

    /**
     * Log an activity related to a supplier.
     */
    private function logActivity(
        Supplier $supplier,
        string $description,
        array $properties = []
    ): void {
        activity()
            ->causedBy(auth()->user())
            ->performedOn($supplier)
            ->withProperties($properties)
            ->log($description);
    }

}


