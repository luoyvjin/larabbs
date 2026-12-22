<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Textarea;

class Reply extends Resource
{
    public static $model = \App\Models\Reply::class;
    public static $title = 'content';
    public static $search = ['content'];
    public static $group = '内容管理';

    public static function label()
    {
        return '回复';
    }

    public static function singularLabel()
    {
        return '回复';
    }

    // 搜索支持：评论内容 / 作者名称 / 话题标题
    protected static function applySearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('content', 'like', "%{$search}%")
                ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"))
                ->orWhereHas('topic', fn($t) => $t->where('title', 'like', "%{$search}%"));
        });
    }

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            Textarea::make('评论内容', 'content')->rules('required'),
            BelongsTo::make('作者', 'user', User::class)->searchable()->rules('required'),
            BelongsTo::make('话题', 'topic', Topic::class)->searchable()->rules('required'),
        ];
    }
}
