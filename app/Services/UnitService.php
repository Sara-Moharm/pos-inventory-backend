<?php

namespace App\Services;
use App\Models\Unit;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class UnitService
{
    /**
     * Get paginated units with optional search and filters.
     */
    public function getUnits(array $filters = []): LengthAwarePaginator
    {
        $query = Unit::query();

        $this->applyUnitFilters($query, $filters);

        return $query
            ->latest()
            ->paginate(15)
            ->withQueryString();
    }

    /**
     * Apply search and filters to the units query.
     */
    private function applyUnitFilters(
        Builder $query,
        array $filters
    ): Builder {
        return $query
            ->when(filled($filters['search'] ?? null), function ($query) use ($filters) {
                $search = $filters['search'];

                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('symbol', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when(
                array_key_exists('is_active', $filters) && $filters['is_active'] !== null,
                fn ($query) => $query->where('is_active', $filters['is_active'])
            );
    }

    /**
     * Create a new unit.
     */
    public function createUnit(array $data): Unit
    {
        return DB::transaction(function () use ($data) {
            $unit = Unit::create($data);

            $this->logActivity(
                $unit,
                'created',
                'Unit created'
            );

            return $unit;
        });
    }

    /**
     * Update an existing unit.
     */
    public function updateUnit(Unit $unit, array $data): Unit
    {
        return DB::transaction(function () use ($unit, $data) {
            $unit->fill($data);

            // Log only when actual changes exist.
            if ($unit->isDirty()) {
                $unit->save();

                $this->logActivity(
                    $unit,
                    'updated',
                    'Unit updated'
                );
            }

            return $unit->refresh();
        });
    }

     /**
     * Toggle unit activation status.
     */
    public function toggleActivationStatus(Unit $unit): Unit
    {
        return DB::transaction(function () use ($unit) {
            $unit->update([
                'is_active' => ! $unit->is_active,
            ]);

            $this->logActivity(
                $unit,
                'updated',
                $unit->is_active
                    ? 'Unit activated'
                    : 'Unit deactivated'
            );

            return $unit->refresh();
        });
    }

    /**
     * Record unit activity.
     */
    private function logActivity(
        Unit $unit,
        string $event,
        string $description
    ): void {
        activity()
            ->performedOn($unit)
            ->causedBy(auth()->user())
            ->event($event)
            ->log($description);
    }
}
