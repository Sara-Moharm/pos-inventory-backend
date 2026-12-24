<?php

namespace App\Services;
use App\Models\Customer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;

class CustomerService
{
    /**
     * Get all customers with optional name or phone_number search.
     */
    public function getCustomers(array $filters = []): LengthAwarePaginator
    {
        return $this->applyCustomerFilters(Customer::query(), $filters)
            ->latest()
            ->paginate(15)
            ->withQueryString();
    }

    /**
     * Helper method to filter customers
     */
    private function applyCustomerFilters(
        Builder $query,
        array $filters
    ): Builder {
        return $query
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
                            ->orWhere('phone_number', 'like', "%{$search}%");
                    });
                }
            );
    }


    /**
     * Create a new customer.
     */
    public function createCustomer(array $data): Customer
    {
        return DB::transaction(function () use ($data) {
            $customer = Customer::create($data);
            $this->logActivity(
                $customer,
                'Created customer',
                [
                    'customer_name' => $customer->first_name . ' ' . $customer->last_name,
                    'phone_number' => $customer->phone_number,
                ]
            );
            return $customer;
        });
    }

    /**
     * Update an existing customer.
     */
    public function updateCustomer(Customer $customer, array $data): Customer
    {
        return DB::transaction(function () use ($customer, $data) {
            $customer->fill($data);

            if (! $customer->isDirty()) {
                return $customer;
            }

            $oldValues = $customer->getOriginal();
            $customer->save();
            $changes = $customer->getChanges();

            $this->logActivity(
                $customer,
                'Updated customer',
                [
                    'old_values' => array_intersect_key($oldValues, $changes),
                    'new_values' => array_intersect_key($changes, $oldValues),
                ]
            );

            return $customer->refresh();
        });
    }

    /**
     * Soft delete a customer.
     */
    public function deleteCustomer(Customer $customer): bool
    {
        return DB::transaction(function () use ($customer) {
            $this->logActivity($customer, 'Deleted customer');
            return $customer->delete();
        });
    }

    /**
     * Get Trashed Customers
     */
    public function getTrashedCustomers(array $filters = []): LengthAwarePaginator
    {
        return $this->applyCustomerFilters(Customer::onlyTrashed(), $filters)
            ->latest()
            ->paginate(15)
            ->withQueryString();
    }
    /**
     * Restore a soft-deleted customer.
     */
    public function restoreCustomer(Customer $customer): Customer
    {
        return DB::transaction(function () use ($customer) {
            $customer->restore();
            $this->logActivity(
                $customer,
                'Restored customer');
            return $customer->refresh();
        });
    }

    /**
     * Permanently delete a customer.
     */
    public function forceDeleteCustomer(Customer $customer): bool
    {
        return DB::transaction(function () use ($customer) {
            $this->logActivity(
                $customer,
                'Permanently deleted customer',
                [
                    'customer_name' => $customer->first_name . ' ' . $customer->last_name,
                    'phone_number' => $customer->phone_number,
                ]
            );
            return (bool) $customer->forceDelete();
        });
    }

    /**
     * Update customer activation status.
     */
    public function toggleActivationStatus(Customer $customer): Customer
    {
        return DB::transaction(function () use ($customer) {
            $customer->is_active = !$customer->is_active;
            $customer->save();

            $this->logActivity(
                $customer,
                $customer->is_active ? 'Activated customer' : 'Deactivated customer',
                [
                    'is_active' => $customer->is_active,
                ]
            );

            return $customer->refresh();
        });
    }
    /**
     * Log an activity related to a customer.
     */
    private function logActivity(
    Customer $customer,
        string $description,
        array $properties = []
    ): void {
        activity()
            ->causedBy(auth()->user())
            ->performedOn($customer)
            ->withProperties($properties)
            ->log($description);
    }
}
