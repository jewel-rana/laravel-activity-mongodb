<?php

namespace Rajtika\Mongovity;

use Illuminate\Support\ServiceProvider;
use Rajtika\Mongovity\Constants\Mongovity;

class MongovityServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/Config/config.php', Mongovity::NAMESPACE);

        $this->loadRoutesFrom(__DIR__ . '/Routes/web.php');

        $this->loadMigrationsFrom(__DIR__ . '/Migrations');
    }

    public function boot(): void
    {
        $this->loadPackageViews();
        $this->configurePublishing();
    }

    protected function loadPackageViews(): void
    {
        $publishedViews = resource_path('views/vendor/' . Mongovity::NAMESPACE);

        $this->loadViewsFrom(
            is_dir($publishedViews) ? $publishedViews : __DIR__ . '/Resources/views',
            Mongovity::NAMESPACE
        );
    }

    protected function configurePublishing(): void
    {
        $this->publishes([
            __DIR__ . '/Config/config.php' => config_path(Mongovity::NAMESPACE . '.php'),
        ], ['mongovity-config', 'config']);

        $this->publishes([
            __DIR__ . '/Migrations/' => database_path('migrations'),
        ], ['mongovity-migrations', 'migrations']);

        $this->publishes([
            __DIR__ . '/Resources/views' => resource_path('views/vendor/' . Mongovity::NAMESPACE),
        ], ['mongovity-views', 'views']);
    }
}
