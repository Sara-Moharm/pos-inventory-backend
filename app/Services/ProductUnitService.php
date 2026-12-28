<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProductUnitService
{
    /**
     *  Get all product units 
     */
    public function getProductUnits(Product $product, array $filters = [])
    {
        return $product->productUnits()
            ->with(['unit', 'product'])
            ->when(
                !empty($filters['unit_id']),
                fn (Builder $query) => $query->where('unit_id', $filters['unit_id'])
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();
    }

    /**
     *  Create a new product unit
     */
    public function createProductUnit(Product $product, array $data): ProductUnit
    {
        return DB::transaction(function () use ($product, $data) {

            $product = Product::whereKey($product->id)
                ->lockForUpdate()
                ->firstOrFail();

            $unit = Unit::whereKey($data['unit_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (!$product->is_active) {
                throw ValidationException::withMessages([
                    'product_id' => 'Cannot add units to an inactive product.',
                ]);
            }

            if (!$unit->is_active) {
                throw ValidationException::withMessages([
                    'unit_id' => 'Cannot use an inactive unit.',
                ]);
            }

            if ($unit->id === $product->base_unit_id) {
                throw ValidationException::withMessages([
                    'unit_id' => 'The base unit is already assigned to this product.',
                ]);
            }

            $productUnit = $product->productUnits()->create([
                'unit_id' => $unit->id,
                'conversion_factor' => $data['conversion_factor'],
            ]);

            $this->logActivity(
                $productUnit,
                'Product unit added',
                $productUnit->getAttributes()
            );

            return $productUnit->load('unit');
        });
    }

    /** 
     *  Update a product unit
    */
    public function updateProductUnit(
        ProductUnit $productUnit,
        array $data
    ): ProductUnit {
        return DB::transaction(function () use ($productUnit, $data) {

            $product = Product::whereKey($productUnit->product_id)
                ->lockForUpdate()
                ->firstOrFail();

            $productUnit = ProductUnit::whereKey($productUnit->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($productUnit->unit_id === $product->base_unit_id) {
                throw ValidationException::withMessages([
                    'product_unit' => 'The base unit conversion factor cannot be changed.',
                ]);
            }

            $productUnit->fill($data);

            if ($productUnit->isDirty()) {
                $changes = $productUnit->getDirty();

                $productUnit->save();

                $this->logActivity(
                    $productUnit,
                    'Product unit updated',
                    $changes
                );
            }

            return $productUnit->refresh()->load('unit');
        });
    }

    /**
     * Delete a product unit
     */
    public function deleteProductUnit(ProductUnit $productUnit): void
    {
        DB::transaction(function () use ($productUnit) {

            $product = Product::whereKey($productUnit->product_id)
                ->lockForUpdate()
                ->firstOrFail();

            $productUnit = ProductUnit::whereKey($productUnit->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($productUnit->unit_id === $product->base_unit_id) {
                throw ValidationException::withMessages([
                    'product_unit' => 'The base unit cannot be deleted.',
                ]);
            }

            $this->logActivity(
                $productUnit,
                'Product unit deleted',
                $productUnit->getAttributes()
            );

            $productUnit->delete();
        });
    }

    /**
     * Record a product unit activity
     */
    private function logActivity(
        ProductUnit $productUnit,
        string $description,
        array $properties = []
    ): void {
        activity()
            ->causedBy(auth()->user())
            ->performedOn($productUnit)
            ->withProperties($properties)
            ->log($description);
    }
}
