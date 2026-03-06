<?php

namespace Database\Seeders;



use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {

      Role::findOrCreate('admin' , 'web');
      Role::findOrCreate('manager' ,  'web');
     Role::findOrCreate('assistant' ,'web');
     Role::findOrCreate('guest' ,'web');

 app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $models = [
            'product',
            'order',
            'category',
            'brand',
            'customer',
            'user',
            'payment',
            'address',
            'orderitem',
            'orderaddress',
            'role',
        ];

         $actions = [
            'view_any',
            'view',
            'create',
            'update',
            'delete',
            'delete_any',
            'restore',
            'restore_any',
        ];

            $this->command->warn(PHP_EOL . 'Creating permissions...');
            foreach ($models as $model) {
                foreach ($actions as $action) {
                    Permission::firstOrCreate([
                        'name' => "{$model}.{$action}",
                        'guard_name' => 'web',
                    ]);
                }
            }

     


            $admin = Role::findByName('admin');
        $admin->syncPermissions(Permission::all());

        $manager = Role::findByName('manager');
        $manager->syncPermissions([ 
       'product.view_any',
       'product.view',
        'product.create',
        'product.update',
        'order.view_any',
        'order.view',
        'order.create',
        'order.update',
        'category.view_any',
        'category.view',
        'brand.view_any',
        'brand.view',
        'customer.view_any',
        'customer.view',
        'customer.create',
        'customer.update',
        'product.restore',
        'product.restore_any',
        'order.restore',
        'order.restore_any',
        'customer.restore',
        'customer.restore_any',
        'user.view_any',
        'user.view',
        'payment.view_any',
        'payment.view',
        'address.view_any',
        'address.view',
        'orderitem.view_any',
        'orderitem.view',
        'orderaddress.view_any',
        'orderaddress.view',
'role.view_any',
'role.view',
        ]);

        $assistant = Role::findByName('assistant');
        $assistant->syncPermissions([
         'product.view_any',
         'product.view',
         'order.view_any',
         'order.view',
         'category.view_any',
        'category.view',
        'brand.view_any',
        'brand.view',
        'customer.view_any',
        'customer.view',
        'customer.create',
        'customer.update',
        'customer.restore',
        'customer.restore_any',
        'payment.view_any',
        'payment.view',
        'address.view_any',
        'address.view',
        'orderitem.view_any',
        'orderitem.view',
        'orderaddress.view_any',
        'orderaddress.view',
'role.view_any',
'role.view',
    
        ]);
        
        $guest = Role::findByName('guest');
        $guest->syncPermissions([
            'product.view_any',
            'product.view',
            'category.view_any',
            'category.view',
            'brand.view_any',
            'brand.view',
           
           
        ]);









    }
}
