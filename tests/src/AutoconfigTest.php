<?php

namespace Test\ICanBoogie\Autoconfig;

use ICanBoogie\Autoconfig\Autoconfig;
use PHPUnit\Framework\TestCase;

final class AutoconfigTest extends TestCase
{
    public function test_sorted_config_paths(): void
    {
        $autoconfig = new Autoconfig(
            base_path: '',
            app_path: '',
            app_paths: [],
            config_paths: [

                'app/all' => Autoconfig::CONFIG_WEIGHT_APP,
                'module' => Autoconfig::CONFIG_WEIGHT_MODULE,
                'framework-b' => Autoconfig::CONFIG_WEIGHT_FRAMEWORK,
                'app/default' => Autoconfig::CONFIG_WEIGHT_APP,
                'framework-a' => Autoconfig::CONFIG_WEIGHT_FRAMEWORK,

            ],
            config_builders: [],
            locale_paths: [],
            filters: [],
        );

        $actual = $autoconfig->sorted_config_paths;

        // Paths of equal weight keep their order.
        $this->assertSame([ 'framework-b', 'framework-a', 'module', 'app/all', 'app/default' ], $actual);
    }

    public function test_sorted_config_paths_follow_changes(): void
    {
        $autoconfig = new Autoconfig(
            base_path: '',
            app_path: '',
            app_paths: [],
            config_paths: [ 'app' => Autoconfig::CONFIG_WEIGHT_APP ],
            config_builders: [],
            locale_paths: [],
            filters: [],
        );

        $actual = $autoconfig->with([
            Autoconfig::ARG_CONFIG_PATHS => [
                'app' => Autoconfig::CONFIG_WEIGHT_APP,
                'framework' => Autoconfig::CONFIG_WEIGHT_FRAMEWORK,
            ],
        ]);

        $this->assertSame([ 'framework', 'app' ], $actual->sorted_config_paths);
    }
}
