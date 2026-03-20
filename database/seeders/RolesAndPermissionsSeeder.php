<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ── PERMISSIONS ──────────────────────────────────────────
        $permissions = [
            // Users
            'user.view', 'user.create', 'user.edit', 'user.delete',

            // Vehicles
            'vehicle.view', 'vehicle.create', 'vehicle.edit', 'vehicle.delete',

            // Customers
            'customer.view', 'customer.create', 'customer.edit', 'customer.delete',

            // Trips
            'trip.view',           // xem tất cả trips
            'trip.view_own',       // chỉ xem của mình (driver)
            'trip.view_company',   // chỉ xem của công ty mình (customer)
            'trip.create',
            'trip.edit',
            'trip.delete',
            'trip.approve',        // dispatcher duyệt
            'trip.confirm',        // customer confirm
            'trip.view_price',     // xem cột giá (ẩn với dispatcher)

            // Price Books
            'pricebook.view', 'pricebook.create', 'pricebook.edit', 'pricebook.delete',

            // Statements
            'statement.view', 'statement.create', 'statement.edit', 'statement.lock',

            // Payroll
            'payroll.view', 'payroll.create', 'payroll.submit', 'payroll.approve',

            // Fuel Logs
            'fuel.view', 'fuel.create',

            // Maintenance
            'maintenance.view', 'maintenance.create', 'maintenance.edit',

            // Reports
            'report.view',

            // Audit Logs
            'audit.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // ── ROLES ─────────────────────────────────────────────────

        // 1. SUPERADMIN
        $superadmin = Role::firstOrCreate(['name' => 'superadmin']);
        $superadmin->syncPermissions([
            'user.view',
            'vehicle.view', 'customer.view',
            'trip.view', 'trip.view_price',
            'pricebook.view',
            'statement.view',
            'payroll.view', 'payroll.approve',
            'fuel.view', 'maintenance.view',
            'report.view', 'audit.view',
        ]);

        // 2. ADMIN (quyền cao nhất)
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions(Permission::all());

        // 3. ACCOUNTANT
        $accountant = Role::firstOrCreate(['name' => 'accountant']);
        $accountant->syncPermissions([
            'customer.view', 'customer.edit',
            'trip.view', 'trip.view_price',          // read-only trips
            'pricebook.view', 'pricebook.create', 'pricebook.edit',
            'statement.view', 'statement.create', 'statement.edit', 'statement.lock',
            'payroll.view', 'payroll.create', 'payroll.submit',
            'fuel.view',
            'report.view',
        ]);

        // 4. DISPATCHER
        $dispatcher = Role::firstOrCreate(['name' => 'dispatcher']);
        $dispatcher->syncPermissions([
            'vehicle.view', 'vehicle.create', 'vehicle.edit',
            'trip.view', 'trip.edit', 'trip.approve',
            // KHÔNG có trip.view_price
            'fuel.view', 'fuel.create',
            'maintenance.view', 'maintenance.create', 'maintenance.edit',
            'report.view',
        ]);

        // 5. DRIVER
        $driver = Role::firstOrCreate(['name' => 'driver']);
        $driver->syncPermissions([
            'trip.view_own', 'trip.create',
            'fuel.create',
        ]);

        // 6. CUSTOMER
        $customer = Role::firstOrCreate(['name' => 'customer']);
        $customer->syncPermissions([
            'trip.view_company', 'trip.confirm',
            'report.view',
        ]);

        $this->command->info('✅ Roles & Permissions seeded!');
    }
}