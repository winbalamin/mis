<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SiteContentSeeder::class,
            MyanmarCopySeeder::class,
            KycCourseSeeder::class,
            PecbSkillsSeeder::class,
            BlogSeeder::class,
        ]);

        $password = env('ADMIN_PASSWORD');
        if (! is_string($password) || $password === '') {
            throw new \RuntimeException('Set ADMIN_PASSWORD in .env before seeding.');
        }

        User::query()->updateOrCreate(
            ['email' => 'admin@mis.com.mm'],
            [
                'name' => 'MIS Administrator',
                'password' => $password,
                'email_verified_at' => now(),
            ]
        );
    }
}
