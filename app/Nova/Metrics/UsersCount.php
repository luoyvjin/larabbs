<?php

namespace App\Nova\Metrics;

use App\Models\User;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Metrics\Value;

class UsersCount extends Value
{
    public function calculate(NovaRequest $request)
    {
        return $this->count($request, User::class);
    }

    public function ranges()
    {
        return [30 => '30 Days', 7 => '7 Days'];
    }

    public function uriKey()
    {
        return 'users-count';
    }
}
