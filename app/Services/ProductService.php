<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Subcategory;
use App\Models\Unit;
use App\Models\ProductUnit;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProductService
{
    /**
     * Get products with optional search and filters.
     */
    public function getProducts(array $filters = []): LengthAwarePaginator
    {
        $query = Product::query()
            ->with(['subcategory', 'baseUnit']);

        $this->applyProductFilters($query, $filters);

        return $query
            ->latest()
            ->paginate(15)
            ->withQueryString();
    }

    /**
     * Apply search and filters.
     */
    private function applyProductFilters(
        Builder $query,
        array $filters
    ): Builder {
        return $query
            ->when(filled($filters['search'] ?? null), function ($query) use ($filters) {
                $search = $filters['search'];

                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%")
                        ->orWhere('barcode', 'like', "%{$search}%");
                });
            })
            ->when(
                filled($filters['subcategory_id'] ?? null),
                fn ($query) => $query->where(
                    'subcategory_id',
                    $filters['subcategory_id']
                )
            )
            ->when(
                filled($filters['base_unit_id'] ?? null),
                fn ($query) => $query->where(
                    'base_unit_id',
                    $filters['base_unit_id']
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
     * Create a new product.
     */
    public function createProduct(array $data): Product
    {
        return DB::transaction(function () use ($data) {

            // Lock and validate the selected subcategory.
            $subcategory = Subcategory::query()
                ->lockForUpdate()
                ->findOrFail($data['subcategory_id']);

            if (! $subcategory->is_active) {
                throw ValidationException::withMessages([
                    'subcategory_id' => 'Cannot create a product under an inactive subcategory.',
                ]);
            }

            // Lock and validate the selected base unit.
            $baseUnit = Unit::query()
                ->lockForUpdate()
                ->findOrFail($data['base_unit_id']);

            if (! $baseUnit->is_active) {
                throw ValidationException::withMessages([
                    'base_unit_id' => 'Cannot use an inactive unit as the base unit.',
                ]);
            }

            $product = Product::create($data);
            $product->productUnits()->create([
                'unit_id' => $product->base_unit_id,
                'conversion_factor' => 1,
            ]);

            $this->logActivity(
                $product,
                'created',
                'Product created'
            );

            return $product->load(['subcategory', 'baseUnit']);
        });
    }

    /**
     * Update an existing product.
     */
    public function updateProduct(Product $product, array $data): Product
    {
        return DB::transaction(function () use ($product, $data) {

            // Validate the new subcategory if it is being changed.
            if (isset($data['subcategory_id'])) {
                $subcategory = Subcategory::query()
                    ->lockForUpdate()
                    ->findOrFail($data['subcategory_id']);

                if (! $subcategory->is_active) {
                    throw ValidationException::withMessages([
                        'subcategory_id' => 'Cannot assign a product to an inactive subcategory.',
                    ]);
                }
            }

            // Validate the new base unit if it is being changed.
            if (isset($data['base_unit_id'])) {
                $baseUnit = Unit::query()
                    ->lockForUpdate()
                    ->findOrFail($data['base_unit_id']);

                if (! $baseUnit->is_active) {
                    throw ValidationException::withMessages([
                        'base_unit_id' => 'Cannot use an inactive unit as the base unit.',
                    ]);
                }
            }

            $product->fill($data);

            // Log only if actual changes exist.
            if ($product->isDirty()) {
                $product->save();

                $this->logActivity(
                    $product,
                    'updated',
                    'Product updated'
                );
            }

            return $product->refresh()
                ->load(['subcategory', 'baseUnit']);
        });
    }

    /**
     * Toggle product activation status.
     */
    public function toggleActivationStatus(Product $product): Product
    {
        return DB::transaction(function () use ($product) {

            $product->update([
                'is_active' => ! $product->is_active,
            ]);

            $this->logActivity(
                $product,
                'updated',
                $product->is_active
                    ? 'Product activated'
                    : 'Product deactivated'
            );

            return $product->refresh()
                ->load(['subcategory', 'baseUnit']);
        });
    }

    /**
     * Record product activity.
     */
    private function logActivity(
        Product $product,
        string $event,
        string $description
    ): void {
        activity()
            ->performedOn($product)
            ->causedBy(auth()->user())
            ->event($event)
            ->log($description);
    }
}

