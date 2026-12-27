<?php

namespace App\Services;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SubcategoryService
{
    // Retrieve subcategories with search and optional category filtering.
    public function getSubcategories(
        array $filters = []
    ): LengthAwarePaginator {
        $query = Subcategory::query()
            ->with('category');

        $this->applySubcategoryFilters($query, $filters);

        return $query
            ->latest()
            ->paginate(15)
            ->withQueryString();
    }

    // Apply shared filters so they can also be reused for other listings.
    private function applySubcategoryFilters(
        Builder $query,
        array $filters
    ): Builder {
        return $query
            ->when(filled($filters['search'] ?? null), function ($query) use ($filters) {
                $search = $filters['search'];

                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when(
                filled($filters['category_id'] ?? null),
                fn ($query) => $query->where(
                    'category_id',
                    $filters['category_id']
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

    // Create a subcategory only under an active main category.
    public function createSubcategory(array $data): Subcategory
    {
        return DB::transaction(function () use ($data) {
            $category = Category::query()
                ->lockForUpdate()
                ->findOrFail($data['category_id']);

            if (! $category->is_active) {
                throw ValidationException::withMessages([
                    'category_id' => 'Cannot create a subcategory under an inactive category.',
                ]);
            }

            $subcategory = Subcategory::create($data);

            $this->logActivity(
                $subcategory,
                'created',
                'Subcategory created'
            );

            return $subcategory->load('category');
        });
    }

    // Update subcategory details and log only actual changes.
    public function updateSubcategory(
        Subcategory $subcategory,
        array $data
    ): Subcategory {
        return DB::transaction(function () use ($subcategory, $data) {
            // Lock the target category when category_id is being changed.
            if (isset($data['category_id'])) {
                $category = Category::query()
                    ->lockForUpdate()
                    ->findOrFail($data['category_id']);

                if (! $category->is_active) {
                    throw ValidationException::withMessages([
                        'category_id' => 'Cannot move a subcategory to an inactive category.',
                    ]);
                }
            }

            $subcategory->fill($data);

            if ($subcategory->isDirty()) {
                $subcategory->save();

                $this->logActivity(
                    $subcategory,
                    'updated',
                    'Subcategory updated'
                );
            }

            return $subcategory->refresh()->load('category');
        });
    }

    // Toggle the subcategory activation status.
    public function toggleActivationStatus(
        Subcategory $subcategory
    ): Subcategory {
        return DB::transaction(function () use ($subcategory) {
            // Prevent activating a subcategory under an inactive category.
            if (! $subcategory->is_active && ! $subcategory->category->is_active) {
                throw ValidationException::withMessages([
                    'subcategory' => 'Cannot activate a subcategory under an inactive category.',
                ]);
            }

            $subcategory->update([
                'is_active' => ! $subcategory->is_active,
            ]);

            $this->logActivity(
                $subcategory,
                'updated',
                $subcategory->is_active
                    ? 'Subcategory activated'
                    : 'Subcategory deactivated'
            );

            return $subcategory->refresh()->load('category');
        });
    }

    // Keep activity logging consistent across service operations.
    private function logActivity(
        Subcategory $subcategory,
        string $event,
        string $description
    ): void {
        activity()
            ->performedOn($subcategory)
            ->causedBy(auth()->user())
            ->event($event)
            ->log($description);
    }
}
