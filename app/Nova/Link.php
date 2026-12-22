<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;

class Link extends Resource
{
    public static $model = \App\Models\Link::class;
    public static $title = 'title';
    public static $search = ['title', 'link'];
    public static $group = '内容管理';

    public static function label()
    {
        return '推荐';
    }

    public static function singularLabel()
    {
        return '推荐';
    }

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('名称', 'title')->sortable()->rules('required', 'max:255'),
            Text::make('链接', 'link')->rules('required', 'url', 'max:255'),
        ];
    }
}
