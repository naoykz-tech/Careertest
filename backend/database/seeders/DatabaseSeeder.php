<?php

namespace Database\Seeders;

use App\Models\Occupation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * すでに投入済みなら何もしない（再起動時の重複投入を防ぐ）。
     */
    public function run(): void
    {
        if (Occupation::count() > 0) {
            return;
        }

        $this->call([
            QuestionSeeder::class,
            OccupationSeeder::class,
        ]);
    }
}
