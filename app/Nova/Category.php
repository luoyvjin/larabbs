<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;

class Category extends Resource
{
    public static $model = \App\Models\Category::class;
    public static $title = 'name';
    public static $search = ['id', 'name', 'description'];
    public static $group = '内容管理';

    public static function label()
    {
        return '分类';
    }

    public static function singularLabel()
    {
        return '分类';
    }

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('名称', 'name')->sortable()->rules('required', 'max:255'),
            Textarea::make('描述', 'description')->rules('nullable'),
        ];
    }
}
