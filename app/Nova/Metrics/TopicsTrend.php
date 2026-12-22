<?php

namespace App\Nova\Metrics;

use App\Models\Topic;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Metrics\Trend;

class TopicsTrend extends Trend
{
    public function calculate(NovaRequest $request)
    {
        return $this->countByDays($request, Topic::class);
    }

    public function ranges()
    {
        return [30 => '30 Days', 7 => '7 Days'];
    }

    public function uriKey()
    {
        return 'topics-trend';
    }
}
