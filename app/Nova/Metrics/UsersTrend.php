<?php

namespace App\Nova\Metrics;

use App\Models\User;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Metrics\Trend;

class UsersTrend extends Trend
{
    public function calculate(NovaRequest $request)
    {
        return $this->countByDays($request, User::class);
    }

    public function ranges()
    {
        return [30 => '30 Days', 7 => '7 Days'];
    }

    public function uriKey()
    {
        return 'users-trend';
    }
}
