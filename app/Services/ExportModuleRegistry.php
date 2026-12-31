<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ExportModuleRegistry
{
    public const CMS = 'cms';
    public const ECOMMERCE = 'ecommerce';
    public const SERVICES = 'services';
    public const MULTI_VENDOR = 'multi_vendor';
    public const ALL = 'all';

    public const LABELS = [
        self::CMS          => 'CMS Content Only',
        self::ECOMMERCE    => 'Ecommerce Module',
        self::SERVICES     => 'Services Module',
        self::MULTI_VENDOR => 'Multi-Vendor Marketplace',
        self::ALL          => 'Whole Website (All Tables)',
    ];

    public const MODULE_TABLES = [
        self::CMS => [
            'pages',
            'page_sections',
            'page_section_fields',
            'page_section_items',
            'field_data',
        ],

        self::ECOMMERCE => [
            'categories',
            'products',
            'product_categories',
            'variations',
            'variation_options',
            'product_variations',
            'units',
            'vendors',
            'purchases',
            'purchase_items',
            'country_shipping_rates',
            'state_shipping_rates',
            'city_shipping_rates',
            'orders',
            'order_items',
        ],

        self::SERVICES => [
            'service_categories',
            'services',
            'service_packages',
            'service_subscriptions',
            'service_payments',
        ],

        self::MULTI_VENDOR => [
            'subscription_packages',
            'vendor_subscriptions',
            'vendor_payouts',
        ],
    ];

    public const SKIPPED_TABLES = [
        'migrations',
        'jobs',
        'job_batches',
        'failed_jobs',
        'sessions',
        'cache',
        'cache_locks',
        'export_logs',
        'import_logs',
    ];

    private const COMPOSER_PACKAGES = [
        self::ECOMMERCE    => 'cms-builder/ecommerce',
        self::SERVICES     => 'cms-builder/services',
        self::MULTI_VENDOR => 'cms-builder/multi-vendor',
    ];

    public static function isInstalled(string $module): bool
    {
        if (in_array($module, [self::CMS, self::ALL], true)) {
            return true;
        }

        $package = self::COMPOSER_PACKAGES[$module] ?? null;
        if (!$package) return false;

        return array_key_exists($package, self::composerRequiredPackages());
    }

    private static function composerRequiredPackages(): array
    {
        static $required = null;
        if ($required !== null) return $required;

        $composerJson = json_decode(File::get(base_path('composer.json')), true) ?? [];

        return $required = array_merge(
            $composerJson['require'] ?? [],
            $composerJson['require-dev'] ?? []
        );
    }

    public static function availableModules(): array
    {
        $available = [];
        foreach (self::LABELS as $module => $label) {
            $available[$module] = [
                'label'     => $label,
                'installed' => self::isInstalled($module),
            ];
        }
        return $available;
    }

    public static function tablesFor(string $module): array
    {
        if ($module === self::ALL) {
            return self::allDatabaseTableNames();
        }

        return self::MODULE_TABLES[$module] ?? [];
    }

    public static function tablesForMany(array $modules): array
    {
        if (in_array(self::ALL, $modules, true)) {
            return self::allDatabaseTableNames();
        }

        $tables = [];
        foreach ($modules as $module) {
            $tables = array_merge($tables, self::MODULE_TABLES[$module] ?? []);
        }

        return array_values(array_unique($tables));
    }

    public static function allDatabaseTableNames(): array
    {
        $tables = DB::table('information_schema.tables')
            ->where('table_schema', DB::connection()->getDatabaseName())
            ->where('table_type', 'BASE TABLE')
            ->selectRaw('table_name as name')
            ->orderBy('name')
            ->pluck('name')
            ->all();

        return array_values(array_diff($tables, self::SKIPPED_TABLES));
    }

    public static function modelClassFor(string $table): ?string
    {
        foreach (self::modelNamespaces() as $prefix => $namespace) {
            if (in_array($table, self::MODULE_TABLES[$prefix] ?? [], true)) {
                foreach (self::candidateClassNames($table) as $name) {
                    $class = $namespace . '\\' . $name;
                    if (class_exists($class)) return $class;
                }
            }
        }

        foreach (self::candidateClassNames($table) as $name) {
            $hostClass = 'App\\Models\\' . $name;
            if (class_exists($hostClass)) return $hostClass;
        }

        return null;
    }

    private static function candidateClassNames(string $table): array
    {
        return array_unique([
            \Illuminate\Support\Str::studly(\Illuminate\Support\Str::singular($table)),
            \Illuminate\Support\Str::studly($table),
        ]);
    }

    private static function modelNamespaces(): array
    {
        return [
            self::ECOMMERCE    => 'CmsBuilder\\Ecommerce\\Models',
            self::SERVICES     => 'CmsBuilder\\Services\\Models',
            self::MULTI_VENDOR => 'CmsBuilder\\MultiVendor\\Models',
        ];
    }
}
