<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Branch;
use App\Http\Requests\BranchRequests\BranchIndexRequest;
use App\Http\Requests\BranchRequests\StoreBranchRequest;
use App\Http\Requests\BranchRequests\UpdateBranchRequest;
use App\Http\Requests\BranchRequests\BranchUsersRequest;
use App\Services\BranchService;
use App\Http\Resources\{BranchResource, UserResource};

class BranchController extends Controller
{
    public function __construct(private BranchService $branchService)
    {
        $this->branchService = $branchService;
    }

    // To get all branches with pagination and search functionality
    public function index(BranchIndexRequest $request)
    {
        $branches = $this->branchService->getBranches(
            $request->validated('search')
        );

        return response()->json([
            'message' => 'Branches retrieved successfully',
            'data' => BranchResource::collection($branches),
        ], 200);
    }

    // To show a specific branch
    public function show(Branch $branch)
    {
        $this->authorize('view', $branch);

        $branch->loadCount('users');

        return response()->json([
            'message' => 'Branch retrieved successfully',
            'data' => new BranchResource($branch),
        ], 200);
    }

    // To get users of a specific branch with optional filters
    public function users(
        BranchUsersRequest $request,
        Branch $branch
    ) {
        $users = $this->branchService->getBranchUsers(
            $branch,
            $request->validated()
        );

        return UserResource::collection($users);
    }

    // To create a new branch
    public function store(StoreBranchRequest $request)
    {
        $branch = $this->branchService->createBranch(
            $request->validated()
        );

        return response()->json([
            'message' => 'Branch created successfully',
            'data' => new BranchResource($branch),
        ], 201);
    }

    // To update a specific branch
    public function update(UpdateBranchRequest $request, Branch $branch)
    {
        $branch = $this->branchService->updateBranch(
            $branch,
            $request->validated()
        );

        return response()->json([
            'message' => 'Branch updated successfully',
            'data' => new BranchResource($branch),
        ], 200);
    }

    /**
     * Toggle branch activation status.
     */
    public function toggleActivationStatus(Branch $branch)
    {
        $this->authorize('toggleActivationStatus', $branch);

        $updatedBranch = $this->branchService
            ->toggleActivationStatus($branch);

        return new BranchResource($updatedBranch);
    }
}
