<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    









    
    const ADMIN_DASHBOARD_ALLOWED = [
        'view_dashboard_products',
        'view_dashboard_orders',
        'view_dashboard_pending_orders',
        'view_dashboard_website_pages',
    ];

    
    const VENDOR_PERMISSIONS = [
        'view_dashboard',
        'view_vendor', 'create_vendor', 'update_vendor', 'delete_vendor',
        'view_purchase', 'create_purchase', 'update_purchase', 'delete_purchase',
        'view_invoice', 'create_invoice',
    ];

    
    const MARKETPLACE_VENDOR_PERMISSIONS = [
        'view_dashboard',
        'view_category', 'view_variation',
        'view_product', 'create_product', 'update_product', 'delete_product',
        'view_order',
    ];

    
    const ADMIN_EXCLUDED = [
        'view_activitylog',

        
        'view_emaillist', 'create_emaillist', 'update_emaillist', 'delete_emaillist',
        'view_lead', 'create_lead', 'update_lead', 'delete_lead',
        'view_emailcampaign', 'create_emailcampaign', 'update_emailcampaign', 'delete_emailcampaign',

        
        'view_ai_insight',

        
        
        
        
        'view_subscriptionpackage', 'create_subscriptionpackage', 'update_subscriptionpackage', 'delete_subscriptionpackage',
        'view_vendorsubscription', 'create_vendorsubscription', 'update_vendorsubscription', 'delete_vendorsubscription',
        'view_vendorpayout', 'create_vendorpayout',

        
        'view_vendor', 'create_vendor', 'update_vendor', 'delete_vendor',
        'view_purchase', 'create_purchase', 'update_purchase', 'delete_purchase',
        'view_invoice', 'create_invoice',

        
        'view_dashboard_revenue',
        'view_dashboard_suppliers',
        'view_dashboard_purchases',
        'view_dashboard_users',
        'view_dashboard_revenue_chart',
        'view_dashboard_status_chart',
        'view_dashboard_top_products_chart',
        'view_dashboard_category_chart',
        'view_dashboard_recent_orders',
        'view_dashboard_recent_purchases',
        'view_dashboard_new_users',
        'view_dashboard_forecast_week',
        'view_dashboard_forecast_month',
        'view_dashboard_forecast_chart',
        'view_dashboard_reorder_predictions',
    ];

    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $allPermissions = Permission::all();

        
        $developerRole = Role::firstOrCreate(['name' => 'developer', 'guard_name' => 'web']);
        $developerRole->syncPermissions($allPermissions);
        $this->command->info('✔ developer → ' . $allPermissions->count() . ' permissions assigned');

        
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $adminPermissions = $allPermissions->filter(
            fn($p) => !in_array($p->name, self::ADMIN_EXCLUDED)
        );
        $adminRole->syncPermissions($adminPermissions);
        $this->command->info('✔ admin     → ' . $adminPermissions->count() . ' permissions assigned');
        $this->command->info('  (excluded: view_activitylog + ' . (count(self::ADMIN_EXCLUDED) - 1) . ' dashboard widgets)');
        $this->command->info('  (dashboard allowed: ' . implode(', ', self::ADMIN_DASHBOARD_ALLOWED) . ')');

        
        $userRole = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);
        $userRole->syncPermissions([]);
        $this->command->info('✔ user      → 0 permissions (no default access)');

        
        $vendorRole = Role::firstOrCreate(['name' => 'vendor', 'guard_name' => 'web']);
        $vendorPermissions = $allPermissions->filter(
            fn($p) => in_array($p->name, self::MARKETPLACE_VENDOR_PERMISSIONS)
        );
        $vendorRole->syncPermissions($vendorPermissions);
        $this->command->info('✔ vendor    → ' . $vendorPermissions->count() . ' permissions assigned (marketplace scope)');

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $this->command->newLine();
        $this->command->info('Role permissions seeded successfully!');
    }
}
