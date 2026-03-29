<?php

declare(strict_types=1);

namespace NikhilAkhiyaniya\FeatureToggles;

use Illuminate\Support\ServiceProvider;
use NikhilAkhiyaniya\FeatureToggles\Contracts\FlagRepository;
use NikhilAkhiyaniya\FeatureToggles\Repositories\ArrayFlagRepository;

class FeatureTogglesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/feature-toggles.php', 'feature-toggles');

        $this->app->singleton(FlagRepository::class, function ($app) {
            $rawFlags = (array) $app['config']->get('feature-toggles.flags', []);
            $rules = [];
            foreach ($rawFlags as $name => $cfg) {
                $rules[(string) $name] = FlagRule::fromArray((array) $cfg);
            }
            return new ArrayFlagRepository($rules);
        });

        $this->app->singleton(FeatureManager::class, function ($app) {
            return new FeatureManager($app->make(FlagRepository::class));
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/feature-toggles.php' => $this->app->configPath('feature-toggles.php'),
            ], 'feature-toggles-config');
        }
    }
}
