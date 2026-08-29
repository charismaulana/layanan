<?php

namespace Database\Seeders;

use App\Models\{Role, Region, MealType, MealLocation, WorkerStatus, Company,
                Department, CutoffSetting, User, MealCard};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles (3 Simplified Roles: User, GS, Catering)
        $roles = [
            ['id' => 1, 'name' => 'User',     'slug' => 'user',     'description' => 'Pekerja / Pengguna Sistem'],
            ['id' => 2, 'name' => 'GS',       'slug' => 'gs',       'description' => 'General Services & Administrator Sistem'],
            ['id' => 3, 'name' => 'Catering', 'slug' => 'catering', 'description' => 'Vendor Pengelola Dapur Katering'],
        ];
        foreach ($roles as $r) {
            Role::updateOrCreate(['id' => $r['id']], $r);
        }

        // 2. Regions
        $regions = [
            ['name' => 'Ramba',       'slug' => 'ramba'],
            ['name' => 'Bentayan',    'slug' => 'bentayan'],
            ['name' => 'Mangunjaya',  'slug' => 'mangunjaya'],
            ['name' => 'Kluang',      'slug' => 'kluang'],
        ];
        foreach ($regions as $r) {
            Region::firstOrCreate(['slug' => $r['slug']], $r);
        }

        // 3. MealTypes (4 Meals only: Breakfast, Lunch, Dinner, Supper)
        $mealTypes = [
            ['name' => 'Breakfast', 'slug' => 'breakfast', 'sort_order' => 1, 'shift_only' => false],
            ['name' => 'Lunch',     'slug' => 'lunch',     'sort_order' => 2, 'shift_only' => false],
            ['name' => 'Dinner',    'slug' => 'dinner',    'sort_order' => 3, 'shift_only' => false],
            ['name' => 'Supper',    'slug' => 'supper',    'sort_order' => 4, 'shift_only' => true],
        ];
        foreach ($mealTypes as $mt) {
            MealType::firstOrCreate(['slug' => $mt['slug']], $mt);
        }

        // 4. MealLocations per region
        $ramba = Region::where('slug', 'ramba')->first();
        $locations = ['Mess Hall Staff', 'Mess Hall Nonstaff', 'Kantor', 'SP'];
        foreach ($locations as $i => $locName) {
            MealLocation::firstOrCreate(
                ['region_id' => $ramba->id, 'name' => $locName],
                ['slug' => Str::slug($locName), 'is_active' => true]
            );
        }
        // Basic locations for other regions
        foreach (['bentayan', 'mangunjaya', 'kluang'] as $slug) {
            $region = Region::where('slug', $slug)->first();
            MealLocation::firstOrCreate(
                ['region_id' => $region->id, 'name' => 'Mess Hall'],
                ['slug' => 'mess-hall', 'is_active' => true]
            );
            MealLocation::firstOrCreate(
                ['region_id' => $region->id, 'name' => 'Kantor'],
                ['slug' => 'kantor', 'is_active' => true]
            );
        }

        // 5. WorkerStatuses
        foreach (['Pekerja', 'TA', 'TKJP', 'Sub Contractor', 'Visitor'] as $ws) {
            WorkerStatus::firstOrCreate(['name' => $ws], ['slug' => Str::slug($ws)]);
        }

        // 6. Company & Department
        $pertamina = Company::firstOrCreate(['code' => 'PEP'], ['name' => 'PT Pertamina EP', 'is_active' => true]);
        
        $officialDepts = [
            'GS', 'ICT', 'SCM', 'HSSE', 'HSSE-SECURITY', 'PO', 'RAM',
            'WS', 'WS-Rig01', 'WS-Rig02', 'WS-Rig03', 'WS-Rig06',
            'FM', 'Relation', 'PE', 'Land Ops', 'OP', 'CID', 'Others'
        ];
        $firstDept = null;
        foreach ($officialDepts as $deptName) {
            $d = Department::firstOrCreate(
                ['name' => $deptName],
                ['code' => strtoupper(Str::slug($deptName)), 'is_active' => true]
            );
            if (!$firstDept) $firstDept = $d;
        }
        $deptGS = Department::where('name', 'GS')->first() ?? $firstDept;

        // 7. Cutoff Setting
        CutoffSetting::firstOrCreate(['name' => 'default'], [
            'cutoff_days_before' => 1,
            'cutoff_time'        => '19:00:00',
            'timezone'           => 'Asia/Jakarta',
            'is_active'          => true,
        ]);

        // 8. Demo Users
        $ramba = Region::where('slug', 'ramba')->first();
        $pepRole   = Role::where('slug', 'pep')->first();
        $pekerja   = WorkerStatus::where('name', 'Pekerja')->first();

        $demoUsers = [
            [
                'name'             => 'System Administrator',
                'email'            => 'sysadmin@ramba.pertamina.com',
                'nomor_pegawai'    => 'SA001',
                'role_slug'        => 'system-admin',
                'is_shift'         => false,
                'department_id'    => $deptGS->id,
            ],
            [
                'name'             => 'Ahmad GS',
                'email'            => 'gs@ramba.pertamina.com',
                'nomor_pegawai'    => 'GS001',
                'role_slug'        => 'gs',
                'is_shift'         => false,
                'department_id'    => $deptGS->id,
            ],
            [
                'name'             => 'Budi Santoso',
                'email'            => 'pep@ramba.pertamina.com',
                'nomor_pegawai'    => 'PEP001',
                'role_slug'        => 'pep',
                'is_shift'         => false,
                'department_id'    => $deptProd->id,
            ],
            [
                'name'             => 'Candra Shift',
                'email'            => 'pep.shift@ramba.pertamina.com',
                'nomor_pegawai'    => 'PEP002',
                'role_slug'        => 'pep',
                'is_shift'         => true,
                'department_id'    => $deptProd->id,
            ],
            [
                'name'             => 'Dewi Admin Dept',
                'email'            => 'admindept@ramba.pertamina.com',
                'nomor_pegawai'    => 'ADM001',
                'role_slug'        => 'admin-departemen',
                'is_shift'         => false,
                'department_id'    => $deptProd->id,
            ],
            [
                'name'             => 'Eka Catering',
                'email'            => 'catering@ramba.pertamina.com',
                'nomor_pegawai'    => 'CAT001',
                'role_slug'        => 'catering',
                'is_shift'         => false,
                'department_id'    => null,
            ],
            [
                'name'             => 'Fauzi Management',
                'email'            => 'management@ramba.pertamina.com',
                'nomor_pegawai'    => 'MGT001',
                'role_slug'        => 'management',
                'is_shift'         => false,
                'department_id'    => $deptProd->id,
            ],
            [
                'name'             => 'Galih Kontraktor',
                'email'            => 'kontraktor@ramba.pertamina.com',
                'nomor_pegawai'    => null,
                'role_slug'        => 'kontraktor',
                'is_shift'         => false,
                'department_id'    => null,
                'registration_status' => 'active', // seeded as approved
            ],
        ];

        foreach ($demoUsers as $du) {
            $role = Role::where('slug', $du['role_slug'])->first();
            $user = User::firstOrCreate(
                ['email' => $du['email']],
                [
                    'name'                => $du['name'],
                    'nomor_pegawai'       => $du['nomor_pegawai'],
                    'password'            => Hash::make('password'),
                    'must_change_password'=> false,
                    'role_id'             => $role->id,
                    'company_id'          => $pertamina->id,
                    'department_id'       => $du['department_id'],
                    'worker_status_id'    => $pekerja->id,
                    'homebase_region_id'  => $ramba->id,
                    'is_shift'            => $du['is_shift'],
                    'is_active'           => true,
                    'registration_status' => $du['registration_status'] ?? 'active',
                ]
            );

            // Create meal card for each user
            if (!$user->mealCard) {
                MealCard::create([
                    'user_id'   => $user->id,
                    'token'     => MealCard::generateToken(),
                    'is_active' => true,
                ]);
            }
        }

        $this->command->info('✅ Seeder selesai! Demo users dibuat.');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            collect($demoUsers)->map(fn($u) => [
                $u['role_slug'], $u['email'], 'password'
            ])->toArray()
        );
    }
}
