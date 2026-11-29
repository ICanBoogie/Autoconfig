<?php

namespace ICanBoogie\Autoconfig;

use ICanBoogie\Config\Builder;

use function array_keys;
use function array_merge;
use function asort;

use const SORT_NUMERIC;

final class Autoconfig
{
    public const string ARG_BASE_PATH = 'base_path';
    public const string ARG_APP_PATH = 'app_path';
    public const string ARG_APP_PATHS = 'app_paths';
    public const string ARG_CONFIG_PATH_WEIGHTS = 'config_path_weights';
    public const string ARG_CONFIG_BUILDERS = 'config_builders';
    public const string ARG_LOCALE_PATHS = 'locale_paths';
    public const string ARG_FILTERS = 'filters';
    public const string ARG_BOOT_CALLABLES = 'boot_callables';

    public const int CONFIG_WEIGHT_FRAMEWORK = -100;
    public const int CONFIG_WEIGHT_MODULE = 0;
    public const int CONFIG_WEIGHT_APP = 100;

    public const string DEFAULT_APP_DIRECTORY = 'app';

    private static ?self $instance = null;

    /**
     * The config paths in the order they must be processed: by weight, the lightest first, so that the heaviest
     * ones override the others. Paths of equal weight keep their order.
     *
     * @var string[]
     */
    public readonly array $config_paths;

    public static function get(): self
    {
        return self::$instance ??= AutoconfigResolver::resolve();
    }

    /**
     * @param array<string> $app_paths
     *     Where _value_ is a directory to scan for the app.
     * @param array<string, int> $config_path_weights
     *     Where _key_ is a config path and _value_ its weight.
     * @param array<class-string, class-string<Builder<object>>> $config_builders
     *     Where _key_ is a config class and _value_ a config builder class.
     * @param array<string> $locale_paths
     *     Where _value_ is a locale directory.
     * @param array<callable-string> $filters
     *     Where _value_ is a callable to amend the Autoconfig.
     * @param array<callable-string> $boot_callables
     *     Where _value_ is a callable invoked with the Application when it boots.
     */
    public function __construct(
        public readonly string $base_path,
        public readonly string $app_path,
        public readonly array $app_paths,
        public readonly array $config_path_weights,
        public readonly array $config_builders,
        public readonly array $locale_paths,
        public readonly array $filters,
        public readonly array $boot_callables = [],
    ) {
        $weights = $config_path_weights;
        asort($weights, SORT_NUMERIC);

        $this->config_paths = array_keys($weights);
    }

    /**
     * @param array{
     *     base_path?: string,
     *     app_path?: string,
     *     app_paths?: array<string>,
     *     config_path_weights?: array<string, int>,
     *     config_builders?: array<class-string, class-string<Builder<object>>>,
     *     locale_paths?: array<string>,
     *     filters?: array<callable-string>,
     *     boot_callables?: array<callable-string>
     * } $changes
     */
    public function with(array $changes): self
    {
        return new self(...array_merge([
            'base_path' => $this->base_path,
            'app_path' => $this->app_path,
            'app_paths' => $this->app_paths,
            'config_path_weights' => $this->config_path_weights,
            'config_builders' => $this->config_builders,
            'locale_paths' => $this->locale_paths,
            'filters' => $this->filters,
            'boot_callables' => $this->boot_callables,
        ], $changes));
    }
}
