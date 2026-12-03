<?php

namespace App\Http\Controllers;

use App\Models\TestCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TestCaseController extends Controller
{
    public function index(): JsonResponse
    {
        $testCases = TestCase::query()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15);

        return response()->json($testCases);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'reference_id' => ['nullable', 'string', 'max:255'],
            'test_type' => ['required', 'string', 'max:100'],
            'steps_to_execute' => ['required', 'string'],
            'expected_result' => ['required', 'string'],
            'build_version' => ['nullable', 'string', 'max:100'],
        ]);

        $testCase = TestCase::create($validated);

        return response()->json($testCase, 201);
    }

    public function show(TestCase $testCase): JsonResponse
    {
        return response()->json($testCase);
    }

    public function update(Request $request, TestCase $testCase): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'reference_id' => ['sometimes', 'nullable', 'string', 'max:255'],
            'test_type' => ['sometimes', 'required', 'string', 'max:100'],
            'steps_to_execute' => ['sometimes', 'required', 'string'],
            'expected_result' => ['sometimes', 'required', 'string'],
            'build_version' => ['sometimes', 'nullable', 'string', 'max:100'],
        ]);

        $testCase->update($validated);

        return response()->json($testCase);
    }

    public function destroy(TestCase $testCase): Response
    {
        $testCase->delete();

        return response()->noContent();
    }
}
