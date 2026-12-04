<?php

namespace Database\Seeders;

use App\Models\TestCase;
use Illuminate\Database\Seeder;

class TestCaseReferenceExampleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $parentTestCase = TestCase::query()->updateOrCreate(
            ['id' => 'TC-DEMO-PARENT'],
            [
                'name' => 'Parent Test Case',
                'description' => 'Parent case for four related test cases.',
                'reference_id' => null,
                'test_type' => 'Functional',
                'steps_to_execute' => 'Run the four child test cases.',
                'expected_result' => 'All four child test cases pass.',
                'build_version' => '1.0.0',
            ],
        );

        foreach (range(1, 4) as $childNumber) {
            $childId = sprintf('TC-DEMO-CHILD-%02d', $childNumber);

            TestCase::query()->updateOrCreate(
                ['id' => $childId],
                [
                    'name' => "Child Test Case {$childNumber}",
                    'description' => 'References the Parent Test Case.',
                    'reference_id' => $parentTestCase->getKey(),
                    'test_type' => 'Functional',
                    'steps_to_execute' => "Run child test case {$childNumber}.",
                    'expected_result' => "Child test case {$childNumber} passes.",
                    'build_version' => '1.0.0',
                ],
            );
        }
    }
}
