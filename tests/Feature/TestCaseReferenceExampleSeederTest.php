<?php

use App\Models\TestCase;
use Database\Seeders\TestCaseReferenceExampleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the reference example seeds a parent and four child test cases', function () {
    $this->seed(TestCaseReferenceExampleSeeder::class);

    $parentTestCase = TestCase::query()->findOrFail('TC-DEMO-PARENT');
    $childTestCases = TestCase::query()
        ->where('reference_id', $parentTestCase->getKey())
        ->orderBy('id')
        ->get();

    expect($parentTestCase->name)->toBe('Parent Test Case')
        ->and($childTestCases)->toHaveCount(4)
        ->and($childTestCases->pluck('id')->all())->toBe([
            'TC-DEMO-CHILD-01',
            'TC-DEMO-CHILD-02',
            'TC-DEMO-CHILD-03',
            'TC-DEMO-CHILD-04',
        ]);
});
