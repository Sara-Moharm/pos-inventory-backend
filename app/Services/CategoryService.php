<?php

namespace App\Services;
use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\Builder;

class CategoryService
{
    /**
     * Get categories list with optional search
     */
    public function getCategories(array $filters = []): LengthAwarePaginator
    {
        $query = Category::query()
            ->withCount('subcategories');

        $this->applyCategoryFilters($query, $filters);

        return $query->latest()
            ->paginate(15)
            ->withQueryString();
    }

    private function applyCategoryFilters(
        Builder $query,
        array $filters
    ): Builder {
        return $query
            ->when(filled($filters['search'] ?? null), function ($query) use ($filters) {
                $search = $filters['search'];

                $query->where('name', 'like', "%{$search}%");
            })
            ->when(
                array_key_exists('is_active', $filters) && $filters['is_active'] !== null,
                fn ($query) => $query->where('is_active', $filters['is_active'])
            );
    }

    /**
     * Create a new category
     */
    public function createCategory(array $data): Category
    {
        return DB::transaction(function () use ($data) {
            $category = Category::create($data);

            $this->logActivity(
                $category,
                'created',
                'Category created'
            );

            return $category;
        });
    }

    /**
     * Update a category
     */

    public function updateCategory(
        Category $category,
        array $data
    ): Category {
        return DB::transaction(function () use ($category, $data) {
            $category->fill($data);

            if ($category->isDirty()) {
                $category->save();

                $this->logActivity(
                    $category,
                    'updated',
                    'Category updated'
                );
            }

            return $category->refresh()->loadCount('subcategories');
        });
    }

    /**
     * Activate or deactivate a category
     */
     
    public function toggleActivationStatus(Category $category): Category
    {
        return DB::transaction(function () use ($category) {

            // Lock the category to prevent concurrent changes.
            $category = Category::query()
                ->lockForUpdate()
                ->findOrFail($category->id);

            // Prevent deactivating a category that has active subcategories.
            if (
                $category->is_active &&
                $category->subcategories()
                    ->where('is_active', true)
                    ->exists()
            ) {
                throw ValidationException::withMessages([
                    'category' => 'Cannot deactivate a category that has active subcategories.',
                ]);
            }

            $category->update([
                'is_active' => ! $category->is_active,
            ]);

            $this->logActivity(
                $category,
                'updated',
                $category->is_active
                    ? 'Category activated'
                    : 'Category deactivated'
            );

            return $category->refresh()->loadCount('subcategories');
        });
    }


    /**
     * Record category activity
     */
    private function logActivity(
        Category $category,
        string $event,
        string $description
    ): void {
        activity()
            ->performedOn($category)
            ->causedBy(auth()->user())
            ->event($event)
            ->log($description);
    }
}
