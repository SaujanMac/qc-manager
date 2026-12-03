<?php

use App\Models\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('test cases persist all supplied details', function () {
    $testCase = TestCase::factory()->create([
        'name' => 'Valid login',
        'description' => 'Verify that a valid user can log in.',
        'reference_id' => 'AUTH-001',
        'test_type' => 'Functional',
        'steps_to_execute' => 'Open the login page, enter valid credentials, and submit.',
        'expected_result' => 'The user is redirected to the dashboard.',
        'build_version' => '1.2.3',
    ]);

    $this->assertModelExists($testCase);
    $this->assertDatabaseHas('test_cases', [
        'id' => $testCase->getKey(),
        'name' => 'Valid login',
        'description' => 'Verify that a valid user can log in.',
        'reference_id' => 'AUTH-001',
        'test_type' => 'Functional',
        'steps_to_execute' => 'Open the login page, enter valid credentials, and submit.',
        'expected_result' => 'The user is redirected to the dashboard.',
        'build_version' => '1.2.3',
    ]);
});
