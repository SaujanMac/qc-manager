<?php

use App\Models\TestCase;
use Database\Seeders\TestCaseReferenceExampleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the test case index lists records', function () {
    TestCase::factory()->create([
        'name' => 'Successful login',
    ]);

    $this->get(route('test-cases.index'))
        ->assertOk()
        ->assertSee('Successful login')
        ->assertSee('Create test case');
});

test('the reference id links to a test case only when it exists', function () {
    $referencedTestCase = TestCase::factory()->create();
    TestCase::factory()->create([
        'reference_id' => (string) $referencedTestCase->getKey(),
    ]);
    TestCase::factory()->create([
        'reference_id' => 'NOT-A-TEST-CASE',
    ]);

    $this->get(route('test-cases.index'))
        ->assertOk()
        ->assertSee(
            'class="table-reference-link" href="'.route('test-cases.show', $referencedTestCase).'"',
            false,
        )
        ->assertSee('NOT-A-TEST-CASE')
        ->assertDontSee('class="table-reference-link" href="'.route('test-cases.show', 'NOT-A-TEST-CASE').'"', false);
});

test('the create form includes the test case fields', function () {
    $this->get(route('test-cases.create'))
        ->assertOk()
        ->assertSee('name="id"', false)
        ->assertSee('#ID')
        ->assertSee('Steps to execute')
        ->assertSee('Expected result')
        ->assertSee('Build version');
});

test('a valid form submission creates a test case', function () {
    $response = $this->post(route('test-cases.store'), [
        'id' => 'TC-AUTH-001',
        'name' => 'Successful login',
        'description' => 'Verify a user can log in.',
        'reference_id' => 'AUTH-001',
        'test_type' => 'Functional',
        'steps_to_execute' => 'Enter valid credentials and submit.',
        'expected_result' => 'The dashboard is displayed.',
        'build_version' => '1.2.3',
    ]);

    $testCase = TestCase::query()->findOrFail('TC-AUTH-001');

    $response->assertRedirect(route('test-cases.show', $testCase));
    $this->assertModelExists($testCase);
    $this->assertDatabaseHas('test_cases', [
        'id' => $testCase->getKey(),
        'reference_id' => 'AUTH-001',
        'name' => 'Successful login',
        'expected_result' => 'The dashboard is displayed.',
    ]);
});

test('invalid submissions return validation errors without creating a test case', function () {
    $this->from(route('test-cases.create'))
        ->post(route('test-cases.store'), [
            'name' => 'Incomplete test case',
        ])
        ->assertRedirect(route('test-cases.create'))
        ->assertSessionHasErrors(['id', 'test_type', 'steps_to_execute', 'expected_result']);

    $this->assertDatabaseEmpty('test_cases');
});

test('the detail page escapes test case content', function () {
    $testCase = TestCase::factory()->create([
        'name' => '<script>alert(1)</script>',
    ]);

    $this->get(route('test-cases.show', $testCase))
        ->assertOk()
        ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
        ->assertDontSee('<script>alert(1)</script>', false);
});

test('the detail page displays all test cases that reference it', function () {
    $this->seed(TestCaseReferenceExampleSeeder::class);

    $this->get(route('test-cases.show', 'TC-DEMO-PARENT'))
        ->assertOk()
        ->assertSee('Parent Test Case')
        ->assertSee('Connected test cases')
        ->assertSee('class="connected-test-case-list" role="list"', false)
        ->assertDontSee('<table class="data-table">', false)
        ->assertSee('TC-DEMO-CHILD-01')
        ->assertSee('TC-DEMO-CHILD-02')
        ->assertSee('TC-DEMO-CHILD-03')
        ->assertSee('TC-DEMO-CHILD-04');
});

test('the edit form is populated with existing test case details', function () {
    $testCase = TestCase::factory()->create([
        'name' => 'Existing test case',
    ]);

    $this->get(route('test-cases.edit', $testCase))
        ->assertOk()
        ->assertSee('Existing test case')
        ->assertSee('name="id"', false)
        ->assertSee('value="'.$testCase->getKey().'"', false)
        ->assertSee('name="name"', false);
});

test('a valid update changes the test case', function () {
    $testCase = TestCase::factory()->create([
        'name' => 'Old test case',
        'reference_id' => 'AUTH-002',
    ]);

    $this->put(route('test-cases.update', $testCase), [
        'id' => $testCase->getKey(),
        'name' => 'Updated test case',
        'description' => 'Updated description.',
        'reference_id' => 'AUTH-002',
        'test_type' => 'Regression',
        'steps_to_execute' => 'Run the updated steps.',
        'expected_result' => 'The updated result is displayed.',
        'build_version' => '2.0.0',
    ])
        ->assertRedirect(route('test-cases.show', $testCase));

    $this->assertDatabaseHas('test_cases', [
        'id' => $testCase->getKey(),
        'name' => 'Updated test case',
        'test_type' => 'Regression',
        'build_version' => '2.0.0',
    ]);
});

test('a test case can be updated with a new unique id', function () {
    $testCase = TestCase::factory()->create();

    $this->put(route('test-cases.update', $testCase), [
        'id' => 'TC-UPDATED-202',
    ])
        ->assertRedirect(route('test-cases.show', 'TC-UPDATED-202'));

    $this->assertDatabaseHas('test_cases', [
        'id' => 'TC-UPDATED-202',
    ]);
    $this->assertDatabaseMissing('test_cases', [
        'id' => $testCase->getKey(),
    ]);
});

test('the id must be unique when creating or updating a test case', function () {
    $existingTestCase = TestCase::factory()->create();
    $anotherTestCase = TestCase::factory()->create();

    $this->from(route('test-cases.create'))
        ->post(route('test-cases.store'), [
            'id' => $existingTestCase->getKey(),
            'name' => 'Duplicate id',
            'test_type' => 'Functional',
            'steps_to_execute' => 'Run the test.',
            'expected_result' => 'The test passes.',
        ])
        ->assertRedirect(route('test-cases.create'))
        ->assertSessionHasErrors('id');

    $this->from(route('test-cases.edit', $existingTestCase))
        ->put(route('test-cases.update', $existingTestCase), [
            'id' => $anotherTestCase->getKey(),
        ])
        ->assertRedirect(route('test-cases.edit', $existingTestCase))
        ->assertSessionHasErrors('id');
});

test('the id is required when updating a test case', function () {
    $testCase = TestCase::factory()->create([
        'name' => 'Original test case',
    ]);

    $this->from(route('test-cases.edit', $testCase))
        ->put(route('test-cases.update', $testCase), [
            'name' => 'Changed test case',
        ])
        ->assertRedirect(route('test-cases.edit', $testCase))
        ->assertSessionHasErrors('id');

    $this->assertDatabaseHas('test_cases', [
        'id' => $testCase->getKey(),
        'name' => 'Original test case',
    ]);
});

test('deleting a test case removes it from the table', function () {
    $testCase = TestCase::factory()->create();

    $this->delete(route('test-cases.destroy', $testCase))
        ->assertRedirect(route('test-cases.index'));

    $this->assertDatabaseMissing('test_cases', [
        'id' => $testCase->getKey(),
    ]);
});
