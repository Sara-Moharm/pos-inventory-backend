<?php

namespace App\Services;
use Spatie\Activitylog\Models\Activity;

class ActivityLogService
{
    public function getActivityLogs()
    {
        return Activity::with(['causer', 'subject'])
            ->latest()
            ->paginate(15);
    }
}
