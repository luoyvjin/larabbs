<?php

namespace App\Services;

use App\Models\Topic;
use App\Models\User;
use Carbon\Carbon;
use Coroowicaksono\ChartJsIntegration\StackedChart;

class ChartService
{
    public function getUserWeekChart()
    {
        $categories = [];
        $data = [];

        foreach ($this->lastSevenDays() as $day) {
            $categories[] = $day->format('m/d');
            $data[] = User::whereDate('created_at', $day->toDateString())->count();
        }

        return (new StackedChart())
            ->title('新增用户（近 7 天）')
            ->uriKey('users-week-chart')
            ->series([[
                'label' => '新增用户',
                'backgroundColor' => '#409EFF',
                'data' => $data,
            ]])
            ->options(['xaxis' => ['categories' => $categories]])
            ->width('1/2');
    }

    public function getTopicWeekChart()
    {
        $categories = [];
        $data = [];

        foreach ($this->lastSevenDays() as $day) {
            $categories[] = $day->format('m/d');
            $data[] = Topic::whereDate('created_at', $day->toDateString())->count();
        }

        return (new StackedChart())
            ->title('新增话题（近 7 天）')
            ->uriKey('topics-week-chart')
            ->series([[
                'label' => '新增话题',
                'backgroundColor' => '#67C23A',
                'data' => $data,
            ]])
            ->options(['xaxis' => ['categories' => $categories]])
            ->width('1/2');
    }

    /** 返回从 6 天前到今天共 7 个 Carbon 日期（按顺序） */
    protected function lastSevenDays(): array
    {
        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $days[] = Carbon::today()->subDays($i);
        }
        return $days;
    }
}
