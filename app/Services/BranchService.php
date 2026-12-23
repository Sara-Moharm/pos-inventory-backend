<?php

namespace App\Services;
use App\Models\Branch;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class BranchService
{
    /**
     * Get branches with optional search.
     */
    public function getBranches(?string $search = null): LengthAwarePaginator
    {
        return Branch::query()
            ->withCount('users')
            ->when(filled($search), function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('governorate', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%")
                        ->orWhere('area', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();
    }

    /**
     * Get users of a specific branch with optional filters.
     */
    public function getBranchUsers(
        Branch $branch,
        array $filters = []
    ): LengthAwarePaginator {

        return $branch->users()
            ->with('roles')
            ->when(
                filled($filters['search'] ?? null),
                function ($query) use ($filters) {
                    $search = $filters['search'];

                    $query->where(function ($query) use ($search) {
                        $query->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhereRaw(
                                "CONCAT(first_name, ' ', last_name) LIKE ?",
                                ["%{$search}%"]
                            )
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone_number', 'like', "%{$search}%");
                    });
                }
            )
            ->when(
                filled($filters['role'] ?? null),
                function ($query) use ($filters) {
                    $query->whereHas('roles', function ($roleQuery) use ($filters) {
                        $roleQuery->where('name', $filters['role'])
                            ->where('guard_name', 'web');
                    });
                }
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();
    }
     /**
     * Create a new branch.
     */
    public function createBranch(array $data): Branch
    {
        return DB::transaction(function () use ($data) {
            $branch = Branch::create($data);

            $this->logActivity(
                $branch,
                'Created branch'
            );

            return $branch;
        });
    }

     /**
     * Update branch information.
     */
    public function updateBranch(Branch $branch, array $data): Branch
    {
        return DB::transaction(function () use ($branch, $data) {
            $oldValues = $branch->only(array_keys($data));

            $branch->fill($data);

            if (! $branch->isDirty()) {
                return $branch;
            }

            $branch->save();

            $changes = $branch->getChanges();

            $newValues = array_intersect_key($changes, $oldValues);
            $oldValues = array_intersect_key($oldValues, $newValues);

            $this->logActivity(
                $branch,
                'Updated branch',
                [
                    'old_values' => $oldValues,
                    'new_values' => $newValues,
                ]
            );

            return $branch->refresh();
        });
    }
    /**
     * Toggle branch activation status.
     */
    public function toggleActivationStatus(Branch $branch): Branch
    {
        return DB::transaction(function () use ($branch) {

            $branch->is_active = ! $branch->is_active;
            $branch->save();

            $this->logActivity(
                $branch,
                $branch->is_active
                    ? 'Activated branch'
                    : 'Deactivated branch',
                [
                    'is_active' => $branch->is_active,
                ]
            );

            return $branch->refresh();
        });
    }

    /**
     * Record branch activity.
     */
    private function logActivity(
        Branch $branch,
        string $description,
        array $properties = []
    ): void {
        activity()
            ->causedBy(auth()->user())
            ->performedOn($branch)
            ->withProperties($properties)
            ->log($description);
    }
}
