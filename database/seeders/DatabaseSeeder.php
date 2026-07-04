<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Plan;
use App\Models\ServiceCategory;
use App\Models\Workshop;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Roles
        Role::create(['name' => 'super_admin']);
        Role::create(['name' => 'owner']);
        Role::create(['name' => 'employee']);
        Role::create(['name' => 'customer']);

        // Create Super Admin
        $superAdmin = User::create([
            'name' => 'مدیر سیستم',
            'email' => 'admin@mehran.com',
            'phone' => '09120000001',
            'password' => Hash::make('password'),
            'is_super_admin' => true,
            'email_verified_at' => now(),
        ]);
        $superAdmin->assignRole('super_admin');

        // Create Workshop Owner
        $owner = User::create([
            'name' => 'علی محمدی',
            'email' => 'owner@mehran.com',
            'phone' => '09120000002',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $owner->assignRole('owner');

        // Create Workshop
        $workshop = Workshop::create([
            'owner_id' => $owner->id,
            'name' => 'تعمیرگاه تخصصی خودرو',
            'slug' => 'mehran-workshop',
            'phone' => '02112345678',
            'address' => 'تهران، خیابان ولیعصر، پلاک ۱۲۳',
            'is_active' => true,
        ]);

        $owner->workshops()->attach($workshop->id, ['role' => 'owner']);

        // Create Employee
        $employee = User::create([
            'name' => 'رضا عباسی',
            'email' => 'employee@mehran.com',
            'phone' => '09120000003',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $employee->assignRole('employee');
        $employee->workshops()->attach($workshop->id, ['role' => 'employee']);

        // Create Customer
        $customerUser = User::create([
            'name' => 'سارا احمدی',
            'email' => 'customer@mehran.com',
            'phone' => '09120000004',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $customerUser->assignRole('customer');

        $customer = Customer::create([
            'workshop_id' => $workshop->id,
            'user_id' => $customerUser->id,
            'name' => 'سارا احمدی',
            'phone' => '09120000004',
            'address' => 'تهران، خیابان انقلاب',
        ]);

        $customerUser->workshops()->attach($workshop->id, ['role' => 'customer']);

        // Create Service Categories
        $categories = ['تعویض روغن', 'جلوبندی', 'تعمیر موتور', 'تعویض لنت', ' خدمات سیستم تهویه'];
        foreach ($categories as $cat) {
            ServiceCategory::create(['workshop_id' => $workshop->id, 'name' => $cat]);
        }

        // Create Plans
        Plan::create([
            'name' => 'پایه',
            'description' => 'مناسب تعمیرگاه‌های کوچک',
            'price' => 299000,
            'duration_days' => 30,
            'max_employees' => 2,
            'max_vehicles' => 100,
            'features' => ['مدیریت مشتریان', 'مدیریت خودروها', 'نوبت‌دهی'],
        ]);

        Plan::create([
            'name' => 'حرفه‌ای',
            'description' => 'مناسب تعمیرگاه‌های متوسط',
            'price' => 599000,
            'duration_days' => 30,
            'max_employees' => 5,
            'max_vehicles' => 500,
            'features' => ['همه امکانات پایه', 'گزارش‌ها', 'پیامک', 'فاکتور PDF'],
        ]);

        Plan::create([
            'name' => 'سازمانی',
            'description' => 'مناسب تعمیرگاه‌های بزرگ',
            'price' => 999000,
            'duration_days' => 30,
            'max_employees' => 999,
            'max_vehicles' => 9999,
            'features' => ['همه امکانات حرفه‌ای', 'چند شعبه‌ای', 'API', 'پشتیبانی اختصاصی'],
        ]);

        $this->command->info('Seed completed successfully!');
        $this->command->info('Super Admin: admin@mehran.com / password');
        $this->command->info('Owner: owner@mehran.com / password');
        $this->command->info('Employee: employee@mehran.com / password');
        $this->command->info('Customer: customer@mehran.com / password');
    }
}
