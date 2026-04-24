<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $pw = env('DEMO_SEED_PASSWORD', 'password');

        User::query()->updateOrCreate(
            ['email' => 'super@winners.test'],
            [
                'name' => 'Super Admin',
                'password' => $pw,
                'role' => UserRole::SuperAdmin,
                'company_id' => null,
            ]
        );

        $company = Company::query()->firstOrCreate(
            ['slug' => 'winners'],
            [
                'name' => 'Winners',
                'is_active' => true,
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'admin@winners.test'],
            [
                'name' => 'Winners Admin',
                'password' => $pw,
                'role' => UserRole::Admin,
                'company_id' => $company->id,
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'user@winners.test'],
            [
                'name' => 'Winners User',
                'password' => $pw,
                'role' => UserRole::User,
                'company_id' => $company->id,
            ]
        );

        WinnersKpiCatalog::seedForWinnersCompany();

        if ($this->command) {
            $this->command->info('Seeded: super@winners.test, admin@winners.test, user@winners.test (password: '.$pw.')');
            $this->command->info('Winners KPI catalog: '.count(WinnersKpiCatalog::rows()).' optional activity rows.');
        }
    }
}
