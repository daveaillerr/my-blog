<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $now = now();

        if (Schema::hasTable('statuses') && DB::table('statuses')->count() === 0) {
            DB::table('statuses')->insert([
                ['display_name' => 'Active', 'created_at' => $now, 'updated_at' => $now],
                ['display_name' => 'Inactive', 'created_at' => $now, 'updated_at' => $now],
                ['display_name' => 'Pending', 'created_at' => $now, 'updated_at' => $now],
            ]);
        }

        if (Schema::hasTable('categories') && DB::table('categories')->count() === 0) {
            DB::table('categories')->insert([
                ['name' => 'Technology', 'color' => '#0d6efd', 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Lifestyle', 'color' => '#198754', 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'News', 'color' => '#6f42c1', 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Tutorial', 'color' => '#fd7e14', 'created_at' => $now, 'updated_at' => $now],
            ]);
        }

        if (Schema::hasTable('tags') && DB::table('tags')->count() === 0) {
            DB::table('tags')->insert([
                ['name' => 'Laravel', 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'PHP', 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'MySQL', 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Exam', 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Tips', 'created_at' => $now, 'updated_at' => $now],
            ]);
        }
    }
}
