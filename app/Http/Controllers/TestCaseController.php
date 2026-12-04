<?php

namespace App\Http\Controllers;

use App\Models\TestCase;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TestCaseController extends Controller
{
    public function index(): View
    {
        $testCases = TestCase::query()
            ->with('referencedTestCase')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15);

        return view('test-cases.index', ['testCases' => $testCases]);
    }

    public function create(): View
    {
        return view('test-cases.create', ['testCase' => new TestCase]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'string', 'max:255', Rule::unique('test_cases')],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'reference_id' => ['nullable', 'string', 'max:255'],
            'test_type' => ['required', 'string', 'max:100'],
            'steps_to_execute' => ['required', 'string'],
            'expected_result' => ['required', 'string'],
            'build_version' => ['nullable', 'string', 'max:100'],
        ]);

        $testCase = TestCase::create($validated);

        return redirect()
            ->route('test-cases.show', $testCase)
            ->with('status', 'Test case created.');
    }

    public function show(TestCase $testCase): View
    {
        $testCase->load('referencingTestCases');

        return view('test-cases.show', ['testCase' => $testCase]);
    }

    public function edit(TestCase $testCase): View
    {
        return view('test-cases.edit', ['testCase' => $testCase]);
    }

    public function update(Request $request, TestCase $testCase): RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'string', 'max:255', Rule::unique('test_cases')->ignore($testCase)],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'reference_id' => ['sometimes', 'nullable', 'string', 'max:255'],
            'test_type' => ['sometimes', 'required', 'string', 'max:100'],
            'steps_to_execute' => ['sometimes', 'required', 'string'],
            'expected_result' => ['sometimes', 'required', 'string'],
            'build_version' => ['sometimes', 'nullable', 'string', 'max:100'],
        ]);

        $testCase->update($validated);

        return redirect()
            ->route('test-cases.show', $testCase)
            ->with('status', 'Test case updated.');
    }

    public function destroy(TestCase $testCase): RedirectResponse
    {
        $testCase->delete();

        return redirect()
            ->route('test-cases.index')
            ->with('status', 'Test case deleted.');
    }
}
