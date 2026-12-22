<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Trix;

class Topic extends Resource
{
    public static $model = \App\Models\Topic::class;
    public static $title = 'title';
    public static $search = ['title'];
    public static $group = '内容管理';

    public static function label()
    {
        return '话题';
    }

    public static function singularLabel()
    {
        return '话题';
    }

    // 搜索支持：标题 / 作者名称 / 分类名称
    protected static function applySearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
                ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"))
                ->orWhereHas('category', fn($c) => $c->where('name', 'like', "%{$search}%"));
        });
    }

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),

            // 点标题直接跳前台话题详情
            Text::make('标题', 'title')
                ->sortable()
                ->rules('required', 'max:255')
                ->asHtml()
                ->displayUsing(fn($value, $resource) =>
                '<a href="' . e($resource->link()) . '" target="_blank">' . e($value) . '</a>'),

            BelongsTo::make('作者', 'user', User::class)->searchable()->rules('required'),
            BelongsTo::make('分类', 'category', Category::class)->searchable()->rules('required'),
            Trix::make('话题内容', 'body')->rules('required'),
        ];
    }
}
