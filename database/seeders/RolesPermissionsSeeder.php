<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'customers.view', 'customers.manage',
            'packages.view', 'packages.manage',
            'invoices.view', 'invoices.manage',
            'payments.view', 'payments.manage',
            'tickets.view', 'tickets.manage',
            'network.view', 'network.manage',
            'users.manage',
            'reports.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $roles = [
            'super_admin' => $permissions,
            'owner' => [
                'customers.view', 'packages.view', 'invoices.view',
                'payments.view', 'tickets.view', 'network.view', 'reports.view',
            ],
            'manager_operasional' => [
                'customers.view', 'customers.manage',
                'packages.view', 'packages.manage',
                'tickets.view', 'tickets.manage',
                'reports.view',
            ],
            'noc' => [
                'network.view', 'network.manage', 'tickets.view',
            ],
            'finance' => [
                'invoices.view', 'invoices.manage',
                'payments.view', 'payments.manage',
                'reports.view',
            ],
            'customer' => [],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            $role->syncPermissions($rolePermissions);
        }

        $owner = User::firstOrCreate(
            ['email' => 'owner@ispbilling.test'],
            ['name' => 'Owner', 'password' => bcrypt('password'), 'role' => 'admin']
        );
        $owner->syncRoles(['owner']);

        $this->assignRoleByEmail('superadmin@ispbilling.test', 'super_admin');
        $this->assignRoleByEmail('admin@ispbilling.test', 'manager_operasional');
        $this->assignRoleByEmail('finance@ispbilling.test', 'finance');
        $this->assignRoleByEmail('noc@ispbilling.test', 'noc');
        $this->assignRoleByEmail('customer@ispbilling.test', 'customer');

        $customerUser = User::where('email', 'customer@ispbilling.test')->first();
        $unlinkedCustomer = Customer::whereNull('user_id')->first();

        if ($customerUser && $unlinkedCustomer) {
            $unlinkedCustomer->update(['user_id' => $customerUser->id]);
        }

        $this->command->info('RolesPermissionsSeeder selesai: '.count($roles).' role, '.count($permissions).' permission.');
    }

    private function assignRoleByEmail(string $email, string $role): void
    {
        $user = User::where('email', $email)->first();

        if ($user) {
            $user->syncRoles([$role]);
        }
    }
}
