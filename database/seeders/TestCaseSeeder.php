<?php

namespace Database\Seeders;

use App\Models\TestCase;
use Illuminate\Database\Seeder;

class TestCaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TestCase::factory()->count(10)->create();

        $this->call(TestCaseReferenceExampleSeeder::class);
    }
}
