<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        $permissions = [
            // FAQs
            'view_faqs', 'create_faqs', 'update_faqs', 'delete_faqs',
            // Roles
            'view_roles', 'create_roles', 'update_roles', 'delete_roles',
            // Users
            'view_users', 'create_users', 'update_users', 'delete_users',
            // Settings
            'view_settings', 'update_settings',
            // E-Commerce
            'view_brands', 'create_brands', 'update_brands', 'delete_brands',
            'view_products', 'create_products', 'update_products', 'delete_products',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // Create Roles
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $editor = Role::firstOrCreate(['name' => 'editor', 'guard_name' => 'web']);

        // Assign all permissions to super_admin and admin
        $superAdmin->syncPermissions($permissions);
        $admin->syncPermissions($permissions);

        // Editor gets limited permissions
        $editor->syncPermissions(['view_faqs', 'create_faqs', 'update_faqs']);

        $this->command->info('✅ Roles and Permissions created successfully!');
    }
}
