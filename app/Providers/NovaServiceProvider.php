<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Laravel\Nova\Cards\Help;
use Laravel\Nova\Nova;
use Laravel\Nova\NovaApplicationServiceProvider;

class NovaServiceProvider extends NovaApplicationServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        \OptimistDigital\NovaSettings\NovaSettings::addSettingsFields([
            \Laravel\Nova\Fields\Text::make('站点名称', 'site_name')->rules('required', 'max:50'),
            \Laravel\Nova\Fields\Text::make('联系邮箱', 'contact_email')->rules('nullable', 'email', 'max:50'),
            \Laravel\Nova\Fields\Textarea::make('SEO - Description', 'seo_description')->rules('nullable', 'max:250'),
            \Laravel\Nova\Fields\Textarea::make('SEO - Keywords', 'seo_keyword')->rules('nullable', 'max:250'),
        ]);
    }


    /**
     * Register the Nova routes.
     *
     * @return void
     */
    protected function routes()
    {
        Nova::routes()
            ->withAuthenticationRoutes()
            ->withPasswordResetRoutes()
            ->register();
    }

    /**
     * Register the Nova gate.
     *
     * This gate determines who can access Nova in non-local environments.
     *
     * @return void
     */
    protected function gate()
    {
        Gate::define('viewNova', function ($user) {
            return in_array($user->email, [
                'summer@example.com',
            ]);
        });
    }

    /**
     * Get the cards that should be displayed on the default Nova dashboard.
     *
     * @return array
     */
    protected function cards()
    {
        $chartService = new \App\Services\ChartService();

        return [
            (new \App\Nova\Metrics\UsersCount)->width('1/2'),
            (new \App\Nova\Metrics\TopicsCount)->width('1/2'),
            $chartService->getUserWeekChart(),
            $chartService->getTopicWeekChart(),
        ];
    }

    /**
     * Get the extra dashboards that should be displayed on the Nova dashboard.
     *
     * @return array
     */
    protected function dashboards()
    {
        return [];
    }

    /**
     * Get the tools that should be listed in the Nova sidebar.
     *
     * @return array
     */
    public function tools()
    {
        return [
            \Vyuldashev\NovaPermission\NovaPermissionTool::make(),
            new \OptimistDigital\NovaSettings\NovaSettings,
        ];
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}
