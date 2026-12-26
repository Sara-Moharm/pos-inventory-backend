<?php

namespace App\Services;
use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class CategoryService
{
    /**
     * Get categories list with optional search
     */
    public function getCategories(?string $search = null): LengthAwarePaginator
    {
        return Category::query()
            ->when(filled($search), function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            // ->withCount('subcategories')
            ->latest()
            ->paginate(15)
            ->withQueryString();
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

            // return $category->refresh()->loadCount('subcategories');
            return $category->refresh();
        });
    }

    /**
     * Activate or deactivate a category
     */
     public function toggleActivationStatus(Category $category): Category
    {
        return DB::transaction(function () use ($category) {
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

            return $category;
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
