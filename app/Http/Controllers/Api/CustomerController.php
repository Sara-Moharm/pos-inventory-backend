<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Http\Requests\CustomerRequests\CustomerIndexRequest;
use App\Http\Requests\CustomerRequests\StoreCustomerRequest;
use App\Http\Requests\CustomerRequests\UpdateCustomerRequest;
use App\Services\CustomerService;
use App\Http\Resources\CustomerResource;

class CustomerController extends Controller
{
    public function __construct(private CustomerService $customerService)
    {
        $this->customerService = $customerService;
    }
    // To get all customers with pagination and search functionality
    public function index(CustomerIndexRequest $request)
    {
        $customers = $this->customerService->getCustomers(
            $request->validated()
        );

        return response()->json([
            'message' => 'Customers retrieved successfully',
            'data' => CustomerResource::collection($customers),
        ], 200);
    }
    // To show a specific customer
    public function show(Customer $customer)
    {
        $this->authorize('view', $customer);

        return response()->json([
            'message' => 'Customer retrieved successfully',
            'data' => new CustomerResource($customer),
        ], 200);
    }

    // To create a new customer
    public function store(StoreCustomerRequest $request)
    {
        $customer = $this->customerService->createCustomer(
            $request->validated()
        );

        return response()->json([
            'message' => 'Customer created successfully',
            'data' =>new CustomerResource($customer),
        ], 201);
    }

    // To update a specific customer
    public function update(UpdateCustomerRequest $request, Customer $customer)
    {
        $customer = $this->customerService->updateCustomer(
            $customer,
            $request->validated()
        );

        return response()->json([
            'message' => 'Customer updated successfully',
            'data' => new CustomerResource($customer),
        ], 200);
    }

    // To trash a specific customer
    public function destroy(Customer $customer)
    {
        $this->authorize('delete', $customer);

        $this->customerService->deleteCustomer($customer);

        return response()->json([
            'message' => 'Customer moved to trash successfully.',
        ], 200);
    }
    // To get trashed customers
    public function trashed(CustomerIndexRequest $request)
    {
        $customers = $this->customerService->getTrashedCustomers(
            $request->validated()
        );

        return response()->json([
            'message' => 'Trashed customers retrieved successfully',
            'data' => CustomerResource::collection($customers),
        ], 200);
    }
    // To restore a specific customer from trash
    public function restore(int $customerId)
    {
        
        $customer = Customer::onlyTrashed()->findOrFail($customerId);

        $this->authorize('restore', $customer);

        $restoredCustomer = $this->customerService->restoreCustomer($customer);

        return response()->json([
            'message' => 'Customer restored successfully.',
            'data' => new CustomerResource($restoredCustomer),
        ], 200);
    }
    
    // To permanently delete a specific customer
    public function forceDelete(int $customerId)
    {
        $customer = Customer::onlyTrashed()->findOrFail($customerId);

        $this->authorize('forceDelete', $customer);

        $this->customerService->forceDeleteCustomer($customer);

        return response()->json([
            'message' => 'Customer permanently deleted successfully.',
        ], 200);
    }

    // To toggle the activation status of a specific customer
    public function toggleActivationStatus(Customer $customer)
    {
        $this->authorize('toggleActivationStatus', $customer);

        $customer = $this->customerService->toggleActivationStatus($customer);

        return response()->json([
            'message' => 'Customer activation status updated successfully.',
            'data' => new CustomerResource($customer),
        ], 200);
    }
}
