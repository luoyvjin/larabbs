<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\Password;
use Laravel\Nova\Fields\Text;
use Vyuldashev\NovaPermission\RoleSelect;

class User extends Resource
{
    public static $model = \App\Models\User::class;
    public static $title = 'name';
    public static $search = ['id', 'name', 'email'];   // 搜索：用户名称 / 邮箱 / ID
    public static $group = '角色及权限';

    public static function label()
    {
        return '用户';
    }

    public static function singularLabel()
    {
        return '用户';
    }

    public function fields(Request $request)
    {
        return [
            ID::make('用户ID')->sortable(),

            Image::make('头像', 'avatar')
                ->disk('public')
                ->path('uploads/images/avatars')
                ->nullable(),

            // 点用户名直接跳前台用户详情
            Text::make('用户名', 'name')
                ->sortable()
                ->rules('required', 'max:255')
                ->asHtml()
                ->displayUsing(fn($value, $resource) =>
                '<a href="' . e(route('users.show', $resource->id)) . '" target="_blank">' . e($value) . '</a>'),

            Text::make('邮箱', 'email')
                ->sortable()
                ->rules('required', 'email', 'max:254')
                ->creationRules('unique:users,email')
                ->updateRules('unique:users,email,{{resourceId}}'),

            Password::make('密码')
                ->onlyOnForms()
                ->creationRules('required', 'string', 'min:8')
                ->updateRules('nullable', 'string', 'min:8'),

            RoleSelect::make('Role', 'roles'),

            DateTime::make('注册时间', 'created_at')->exceptOnForms()->sortable(),
        ];
    }
}
