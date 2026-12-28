<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{AuthController,
                              UserController, 
                              ActivityLogController, 
                              CustomerController, 
                              BranchController, 
                              SupplierController, 
                              CategoryController, 
                              SubcategoryController,
                              UnitController,
                              ProductController,
                              ProductUnitController
                            };


// API to user logout: POST:http://127.0.0.1:8000/api/user/login
Route::post('/user/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function (){
    // API to get the currently authenticated user's information
    // GET: http://127.0.0.1:8000/api/user/me
    Route::get('/user/me', [AuthController::class, 'me']);
    Route::middleware('role:owner')->group(function () {
        // Get all users (Owner only)
        // GET: http://127.0.0.1:8000/api/users
        Route::get('/users', [UserController::class, 'index']);
        // Create a new user (Owner only)
        // POST: http://127.0.0.1:8000/api/users
        Route::post('/users', [UserController::class, 'store']);
        // Get all soft-deleted users
        // GET: http://127.0.0.1:8000/api/users/trashed
        Route::get('/users/trashed', [UserController::class, 'trashed']);
        // Get a specific user
        // GET: http://127.0.0.1:8000/api/users/{user}
        Route::get('/users/{user}', [UserController::class, 'show']);
        // Update a specific user (Owner only)
        // PATCH: http://127.0.0.1:8000/api/users/{user}
        Route::patch('/users/{user}', [UserController::class, 'update']);
        // Owner updates another user's personal information
        // PATCH: http://127.0.1:8000/api/users/{user}/personal-info
        Route::patch('/users/{user}/personal-info', [UserController::class, 'updateUserPersonalInfo']);
        // Owner resets another user's password
        // PATCH: http://127.0.1:8000/api/users/{user}/password
        Route::patch('/users/{user}/password', [UserController::class, 'resetUserPassword']);
        // Activate or deactivate a user (Owner only)
        // PATCH: http://127.0.1:8000/api/users/{user}/toggle-status
        Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleActivationStatus']);
        // Move a user to trash (Owner only)
        // DELETE: http://127.0.1:8000/api/users/{user}
        Route::delete('/users/{user}', [UserController::class, 'destroy']);
        // Restore a soft-deleted user (Owner only)
        // PATCH: http://127.0.1:8000/api/users/{id}/restore
        Route::patch('/users/{id}/restore', [UserController::class, 'restore']);
        // Permanently delete a soft-deleted user (Owner only)
        // DELETE: http://127.0.1:8000/api/users/{id}/force-delete
        Route::delete('/users/{id}/force-delete', [UserController::class, 'forceDestroy']);
        // Change a user's role (Owner only)
        // PATCH: http://127.0.1:8000/api/users/{user}/role
        Route::patch('/users/{user}/role', [UserController::class, 'changeRole']);
        // Activity logs (Owner only)
        // GET: http://127.0.1:8000/api/activity-logs
        Route::get('/activity-logs', [ActivityLogController::class, 'index']);
        // Toggle customer activation status (Owner only)
        Route::patch('/customers/{customer}/toggle-status', [CustomerController::class, 'toggleActivationStatus']);
        // Get all branches (Owner only)
        // GET: http://127.0.1:8000/api/branches
        Route::get('/branches', [BranchController::class, 'index']);
        // Get a specific branch (Owner only)
        // GET: http://127.0.1:8000/api/branches/{branch}
        Route::get('/branches/{branch}', [BranchController::class, 'show']);
        // Create a new branch (Owner only)
        // POST: http://127.0.1:8000/api/branches
        Route::post('/branches', [BranchController::class, 'store']);
        // Update a specific branch (Owner only)
        // PATCH: http://127.0.1:8000/api/branches/{branch}
        Route::patch('/branches/{branch}', [BranchController::class, 'update']);
        // Toggle branch activation status (Owner only)
        // PATCH: http://127.0.1:8000/api/branches/{branch}/toggle-status
        Route::patch(
            '/branches/{branch}/toggle-status',
            [BranchController::class, 'toggleActivationStatus']
        );
        // Get users of a specific branch with optional filters (Owner only)
        // GET: http://127.0.1:8000/api/branches/{branch}/users
        Route::get(
            '/branches/{branch}/users',
            [BranchController::class, 'users']
        );
        // Toggle supplier activation status
        // PATCH: http://127.0.0.1:8000/api/suppliers/{supplier}/toggle-status
        Route::patch('/suppliers/{supplier}/toggle-status', [SupplierController::class, 'toggleActivationStatus']);
        // Get all categories
        // GET: http://127.0.1:8000/api/categories
        Route::get('/categories', [CategoryController::class, 'index']);
        // Create category
        // POST: http://127.0.1:8000//api/categories
        Route::post('/categories', [CategoryController::class, 'store']);
        // Show category
        // GET: http://127.0.1:8000/api/categories/{category}
        Route::get('/categories/{category}', [CategoryController::class, 'show']);
        // Update category
        // PATCH: http://127.0.1:8000/api/categories/{category}
        Route::patch('/categories/{category}', [CategoryController::class, 'update']);
        // Toggle category activation status
        // PATCH: http://127.0.1:8000/api/categories/{category}/toggle-status
        Route::patch(
            '/categories/{category}/toggle-status',
            [CategoryController::class, 'toggleActivationStatus']
        );
        // Get all subcategories
        // GET: http://localhost:8000/api/subcategories
        Route::get('/subcategories', [SubcategoryController::class, 'index']);
        // Show a subcategory
        // GET: http://localhost:8000/api/subcategories/{subcategory}
        Route::get('/subcategories/{subcategory}', [SubcategoryController::class, 'show']);
        // Create a category
        // POST: http://localhost:8000/api/subcategories
        Route::post('/subcategories', [SubcategoryController::class, 'store']);
        // Update a category
        // PATCH: http://localhost:8000/api/subcategories/{subcategory}
        Route::patch('/subcategories/{subcategory}', [SubcategoryController::class, 'update']);
        // Toggle subcategory activation status
        // PATCH: http://localhost:8000/api/subcategories/{subcategory}/toggle-status
        Route::patch('/subcategories/{subcategory}/toggle-status', [
            SubcategoryController::class,
            'toggleActivationStatus',
        ]);
        // Get all units
        // GET: http://localhost:8000/api/units
        Route::get('/units', [UnitController::class, 'index']);
        // Show a unit
        // GET: http://localhost:8000/api/units/{unit}
        Route::get('/units/{unit}', [UnitController::class, 'show']);
        // Create a unit
        // POST: http://localhost:8000/api/units
        Route::post('/units', [UnitController::class, 'store']);
        // update a unit
        // PATCH: http://localhost:8000/api/units/{unit}
        Route::patch('/units/{unit}', [UnitController::class, 'update']);
        // Toggle unit activation status
        // PATCH: http://localhost:8000/api/units/{unit}/toggle-status
        Route::patch('/units/{unit}/toggle-status', [
            UnitController::class,
            'toggleActivationStatus',
        ]);
        // Get all products
        // GET: http://localhost:8000/api/products
        Route::get('/products', [ProductController::class, 'index']);
        // Show a product
        // GET: http://localhost:8000/api/products/{product}
        Route::get('/products/{product}', [ProductController::class, 'show']);
        // Create a product
        // POST: http://localhost:8000/api/products
        Route::post('/products', [ProductController::class, 'store']);
        // update a product
        // PATCH: http://localhost:8000/api/products/{product}
        Route::patch('/products/{product}', [ProductController::class, 'update']);
        // Toggle product activation status
        // PATCH: http://localhost:8000/api/products/{product}/toggle-status
        Route::patch(
            '/products/{product}/toggle-status',
            [ProductController::class, 'toggleActivationStatus']
        );
        // Get all product units
        // GET: http://localhost:8000/api/products/{product}/units
        Route::get(
            '/products/{product}/units',
            [ProductUnitController::class, 'index']
        );
        // Show a specific unit for a product
        // GET: http://localhost:8000/api/products/{product}/units/{productUnit}
        Route::get(
            '/products/{product}/units/{productUnit}',
            [ProductUnitController::class, 'show']
        );
         // Create a product unit
        // POST: http://localhost:8000/api/products/{product}/units
        Route::post(
            '/products/{product}/units',
            [ProductUnitController::class, 'store']
        );
        // update a product unit
        // PATCH: http://localhost:8000/api/products/{product}/units/{productUnit}
        Route::patch(
            '/products/{product}/units/{productUnit}',
            [ProductUnitController::class, 'update']
        );
        // Delete a product unit
        // DELETE: http://localhost:8000/api/products/{product}/units/{productUnit}
        Route::delete(
            '/products/{product}/units/{productUnit}',
            [ProductUnitController::class, 'destroy']
        );
    });
    // Owner and Manager
    Route::middleware('role:owner|manager')->group(function () {
        // Get all customers
        // GET: http://127.0.0.1:8000/api/customers
        Route::get('/customers', [CustomerController::class, 'index']);
        // Get all soft-deleted customers
        // GET: http://127.0.0.1:8000/api/customers/trashed
        Route::get('/customers/trashed', [CustomerController::class, 'trashed']);
        // Get a specific customer
        // GET: http://127.0.0.1:8000/api/customers/{customer}
        Route::get('/customers/{customer}', [CustomerController::class, 'show']);
        // Create a new customer
        // POST: http://127.0.0.1:8000/api/customers
        Route::post('/customers', [CustomerController::class, 'store']);
        // Update a customer
        // PATCH: http://127.0.0.1:8000/api/customers/{customer}
        Route::patch('/customers/{customer}', [CustomerController::class, 'update']);
        // Soft delete a customer
        // DELETE: http://127.0.0.1:8000/api/customers/{customer}
        Route::delete('/customers/{customer}', [CustomerController::class, 'destroy']);
        // Restore a soft-deleted customer
        // PATCH: http://127.0.0.1:8000/api/customers/{customerId}/restore
        Route::patch('/customers/{customerId}/restore', [CustomerController::class, 'restore']);
        // Permanently delete a customer
        // DELETE: http://127.0.0.1:8000/api/customers/{customerId}/force-delete
        Route::delete('/customers/{customerId}/force-delete', [CustomerController::class, 'forceDelete']);
        // Get all suppliers
        // GET: http://127.0.0.1:8000/api/suppliers
        Route::get('/suppliers', [SupplierController::class, 'index']);
        // Get all soft-deleted suppliers
        // GET: http://127.0.0.1:8000/api/suppliers/trashed
        Route::get('/suppliers/trashed', [SupplierController::class, 'trashed']);
        // Get a specific supplier
        // GET: http://127.0.0.1:8000/api/suppliers/{supplier}
        Route::get('/suppliers/{supplier}', [SupplierController::class, 'show']);
        // Create a new supplier
        // POST: http://127.0.0.1:8000/api/suppliers
        Route::post('/suppliers', [SupplierController::class, 'store']);
        // Update a supplier
        // PATCH: http://127.0.0.1:8000/api/suppliers/{supplier}
        Route::patch('/suppliers/{supplier}', [SupplierController::class, 'update']);
        // Move a supplier to trash
        // DELETE: http://127.0.0.1:8000/api/suppliers/{supplier}
        Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy']);
        // Restore a trashed supplier
        // PATCH: http://127.0.0.1:8000/api/suppliers/{supplierId}/restore
        Route::patch('/suppliers/{supplierId}/restore', [SupplierController::class, 'restore']);
        // Permanently delete a supplier
        // DELETE: http://127.0.0.1:8000/api/suppliers/{supplierId}/force-delete
        Route::delete('/suppliers/{supplierId}/force-delete', [SupplierController::class, 'forceDelete']);
    });
    // Update the authenticated user's avatar
    // PATCH: http://127.0.1:8000/api/user/avatar
    Route::post('/user/avatar', [UserController::class, 'updateAvatar']);
    // Remove the authenticated user's avatar
    // DELETE: http://127.0.1:8000/api/user/avatar
    Route::delete('/user/avatar', [UserController::class, 'removeAvatar']);
    // Update authenticated user's personal information
    // PATCH: http://127.0.1:8000/api/user/profile/personal-info
    Route::patch('/user/profile/personal-info', [UserController::class, 'updateOwnPersonalInfo']);
    // Change authenticated user's password
    // PATCH: http://127.0.1:8000/api/user/password
    Route::patch('/user/password', [UserController::class, 'updateOwnPassword']);
    // API to user logout: POST:http://127.0.0.1:8000/api/user/logout
    Route::post('/user/logout', [AuthController::class, 'logout']);
});
