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

    public static $searchRelations = [                 // ← 新增：关联表字段
        'user' => ['name'],                            //   作者名（关联 user 表的 name）
        'category' => ['name'],                        //   分类名（关联 category 表的 name）
    ];

    public static $group = '内容管理';



    public static function label()
    {
        return '话题';
    }

    public static function singularLabel()
    {
        return '话题';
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
