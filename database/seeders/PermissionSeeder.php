<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['name' => 'manage_events', 'description' => 'Create, edit, delete, approve events'],
            ['name' => 'manage_users', 'description' => 'View, edit, delete users, reset passwords'],
            ['name' => 'manage_tickets', 'description' => 'View and manage ticket sales'],
            ['name' => 'manage_payments', 'description' => 'View and manage payment transactions'],
            ['name' => 'view_reports', 'description' => 'View analytics and reports'],
            ['name' => 'assign_roles', 'description' => 'Assign roles and permissions to users'],
            ['name' => 'create_events', 'description' => 'Create new events'],
            ['name' => 'purchase_tickets', 'description' => 'Purchase tickets for events'],
            ['name' => 'participate_events', 'description' => 'Participate in events'],
            ['name' => 'update_own_events', 'description' => 'Update own events'],
            ['name' => 'delete_own_events', 'description' => 'Delete own events'],
            ['name' => 'view_tickets', 'description' => 'View own purchased tickets'],
            ['name' => 'download_tickets', 'description' => 'Download own purchased tickets'],
            ['name' => 'view_orders', 'description' => 'View own orders'],
            ['name' => 'view_single_order', 'description' => 'View details of a single order'],
            ['name' => 'cancel_order', 'description' => 'Cancel an order'],
        ];
        DB::table('permissions')->insert($permissions);

        // Assign permissions to roles
        $rolePermissions = [
            // Admin gets all permissions
            ['role' => 'admin', 'permission' => 'manage_events'],
            ['role' => 'admin', 'permission' => 'manage_users'],
            ['role' => 'admin', 'permission' => 'manage_tickets'],
            ['role' => 'admin', 'permission' => 'manage_payments'],
            ['role' => 'admin', 'permission' => 'view_reports'],
            ['role' => 'admin', 'permission' => 'assign_roles'],
            // Event Admin gets event/ticket/payment/report permissions
            ['role' => 'event_admin', 'permission' => 'manage_events'],
            ['role' => 'event_admin', 'permission' => 'manage_tickets'],
            ['role' => 'event_admin', 'permission' => 'manage_payments'],
            ['role' => 'event_admin', 'permission' => 'view_reports'],
            // User can create, update, and delete their own events, purchase tickets, view/download their tickets, and manage their orders
            ['role' => 'user', 'permission' => 'create_events'],
            ['role' => 'user', 'permission' => 'update_own_events'],
            ['role' => 'user', 'permission' => 'delete_own_events'],
            ['role' => 'user', 'permission' => 'purchase_tickets'],
            ['role' => 'user', 'permission' => 'view_tickets'],
            ['role' => 'user', 'permission' => 'download_tickets'],
            ['role' => 'user', 'permission' => 'view_orders'],
            ['role' => 'user', 'permission' => 'view_single_order'],
            ['role' => 'user', 'permission' => 'cancel_order'],
        ];
        foreach ($rolePermissions as $rp) {
            $permissionId = DB::table('permissions')->where('name', $rp['permission'])->value('id');
            DB::table('role_permissions')->insert([
                'role' => $rp['role'],
                'permission_id' => $permissionId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
