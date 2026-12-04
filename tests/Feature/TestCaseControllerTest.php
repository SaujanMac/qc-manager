<?php

use App\Models\TestCase;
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

test('the create form includes the test case fields', function () {
    $this->get(route('test-cases.create'))
        ->assertOk()
        ->assertSee('Steps to execute')
        ->assertSee('Expected result')
        ->assertSee('Build version');
});

test('a valid form submission creates a test case', function () {
    $response = $this->post(route('test-cases.store'), [
        'name' => 'Successful login',
        'description' => 'Verify a user can log in.',
        'reference_id' => 'AUTH-001',
        'test_type' => 'Functional',
        'steps_to_execute' => 'Enter valid credentials and submit.',
        'expected_result' => 'The dashboard is displayed.',
        'build_version' => '1.2.3',
    ]);

    $testCase = TestCase::query()->where('reference_id', 'AUTH-001')->firstOrFail();

    $response->assertRedirect(route('test-cases.show', $testCase));
    $this->assertModelExists($testCase);
    $this->assertDatabaseHas('test_cases', [
        'id' => $testCase->getKey(),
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
        ->assertSessionHasErrors(['test_type', 'steps_to_execute', 'expected_result']);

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

test('the edit form is populated with existing test case details', function () {
    $testCase = TestCase::factory()->create([
        'name' => 'Existing test case',
    ]);

    $this->get(route('test-cases.edit', $testCase))
        ->assertOk()
        ->assertSee('Existing test case')
        ->assertSee('name="name"', false);
});

test('a valid update changes the test case', function () {
    $testCase = TestCase::factory()->create([
        'name' => 'Old test case',
        'reference_id' => 'AUTH-002',
    ]);

    $this->put(route('test-cases.update', $testCase), [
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

test('deleting a test case removes it from the table', function () {
    $testCase = TestCase::factory()->create();

    $this->delete(route('test-cases.destroy', $testCase))
        ->assertRedirect(route('test-cases.index'));

    $this->assertDatabaseMissing('test_cases', [
        'id' => $testCase->getKey(),
    ]);
});
