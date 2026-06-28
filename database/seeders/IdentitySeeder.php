<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class IdentitySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // Outlets
            $outlets = [
                [
                    'id' => Str::ulid()->toString(),
                    'code' => 'SMG01',
                    'name' => 'Cabang Semarang',
                    'address' => 'Jl. Pemuda No. 1, Semarang',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'id' => Str::ulid()->toString(),
                    'code' => 'KDL01',
                    'name' => 'Cabang Kendal',
                    'address' => 'Jl. Pantura No. 10, Kendal',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ];
            DB::table('core_outlets')->insert($outlets);

            $semarangId = $outlets[0]['id'];
            $kendalId = $outlets[1]['id'];

            // Departments
            $departments = [
                [
                    'id' => Str::ulid()->toString(),
                    'code' => 'MGT',
                    'name' => 'Management',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'id' => Str::ulid()->toString(),
                    'code' => 'OPS',
                    'name' => 'Operations',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ];
            DB::table('hr_departments')->insert($departments);

            $mgtDeptId = $departments[0]['id'];
            $opsDeptId = $departments[1]['id'];

            // Positions
            $positions = [
                [
                    'id' => Str::ulid()->toString(),
                    'department_id' => $mgtDeptId,
                    'code' => 'SA',
                    'title' => 'Superadmin',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'id' => Str::ulid()->toString(),
                    'department_id' => $opsDeptId,
                    'code' => 'MGR',
                    'title' => 'Manajer',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'id' => Str::ulid()->toString(),
                    'department_id' => $opsDeptId,
                    'code' => 'KSR',
                    'title' => 'Kasir',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ];
            DB::table('hr_positions')->insert($positions);

            $saPosId = $positions[0]['id'];
            $mgrPosId = $positions[1]['id'];
            $ksrPosId = $positions[2]['id'];

            // Employees
            $employees = [
                [
                    'id' => Str::ulid()->toString(),
                    'outlet_id' => $semarangId,
                    'position_id' => $saPosId,
                    'employee_code' => 'EMP-SA',
                    'full_name' => 'Super Admin',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'id' => Str::ulid()->toString(),
                    'outlet_id' => $semarangId,
                    'position_id' => $mgrPosId,
                    'employee_code' => 'EMP-MGR',
                    'full_name' => 'Manajer Semarang',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'id' => Str::ulid()->toString(),
                    'outlet_id' => $kendalId,
                    'position_id' => $ksrPosId,
                    'employee_code' => 'EMP-KSR',
                    'full_name' => 'Kasir Kendal',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ];
            DB::table('hr_employees')->insert($employees);

            // Users
            $users = [
                [
                    'id' => Str::ulid()->toString(),
                    'employee_id' => $employees[0]['id'],
                    'role_code' => 'SA',
                    'email' => 'superadmin@pos.local',
                    'password' => Hash::make('password'),
                    'pos_pin' => Hash::make('123456'),
                    'is_active' => true,
                    'force_change_credentials' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'id' => Str::ulid()->toString(),
                    'employee_id' => $employees[1]['id'],
                    'role_code' => 'MGR',
                    'email' => 'manajer@pos.local',
                    'password' => Hash::make('password'),
                    'pos_pin' => Hash::make('123456'),
                    'is_active' => true,
                    'force_change_credentials' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'id' => Str::ulid()->toString(),
                    'employee_id' => $employees[2]['id'],
                    'role_code' => 'KSR',
                    'email' => 'kasir@pos.local',
                    'password' => Hash::make('password'),
                    'pos_pin' => Hash::make('123456'),
                    'is_active' => true,
                    'force_change_credentials' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ];
            DB::table('auth_users')->insert($users);

            // User Outlets
            $userOutlets = [
                ['user_id' => $users[0]['id'], 'outlet_id' => $semarangId],
                ['user_id' => $users[0]['id'], 'outlet_id' => $kendalId],
                ['user_id' => $users[1]['id'], 'outlet_id' => $semarangId],
                ['user_id' => $users[2]['id'], 'outlet_id' => $kendalId],
            ];
            DB::table('auth_user_outlets')->insert($userOutlets);
        });
    }
}
