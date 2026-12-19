<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogService;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Http\Request;
use App\Http\Resources\ActivityLogResource;

class ActivityLogController extends Controller
{
    public function __construct(
        private ActivityLogService $activityLogService
    ) {
        $this->activityLogService = $activityLogService;
    }

    public function index()
    {
        $this->authorize('viewAny', Activity::class);

        $activityLogs = $this->activityLogService->getActivityLogs();

         return ActivityLogResource::collection($activityLogs);
    }
}
