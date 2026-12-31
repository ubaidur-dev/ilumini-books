<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\File;

class DefaultPermissionSeeder extends Seeder
{
    public function run(): void
    {
        $filePath = storage_path('permissions.json');

        if (!File::exists($filePath)) {
            $this->command->error(":x: permissions.json file not found at {$filePath}!");
            return;
        }

        $json = File::get($filePath);
        $data = json_decode($json, true);

        if (!$data) {
            $this->command->error(":x: Invalid JSON format in permissions.json!");
            return;
        }

        
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        foreach ($data as $moduleClass => $moduleData) {
            $group       = $moduleData['group'] ?? null;
            $moduleName  = $moduleData['module_name'];
            $permissions = $moduleData['permissions'];

            foreach ($permissions as $permission) {
                Permission::updateOrCreate(
                    ['name' => $permission, 'guard_name' => 'web'],
                    [
                        'module'       => $moduleClass,
                        'display_name' => $moduleName,
                        'group'        => $group,
                    ]
                );

                $this->command->info("✔ {$permission} ({$moduleClass}) [Group: {$group}]");
            }
        }

        $this->command->info('All permissions seeded successfully!');
    }
}
