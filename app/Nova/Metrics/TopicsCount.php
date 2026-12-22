<?php

namespace App\Nova\Metrics;

use App\Models\Topic;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Metrics\Value;

class TopicsCount extends Value
{
    public function calculate(NovaRequest $request)
    {
        return $this->count($request, Topic::class);
    }

    public function ranges()
    {
        return [7 => '7 Days', 30 => '30 Days'];
    }

    public function uriKey()
    {
        return 'topics-count';
    }
}
