@extends('layouts.app')

@section('title', 'Test Cases | '.config('app.name'))

@section('content')
    <div class="page-header">
        <div>
            <p class="page-kicker">Quality management</p>
            <h1 class="page-title">Test cases</h1>
            <p class="page-description">Manage the steps, expected results, and build versions for your tests.</p>
        </div>

        <a class="button button--primary" href="{{ route('test-cases.create') }}">Create test case</a>
    </div>

    @if (session('status'))
        <div class="status-message" role="status">{{ session('status') }}</div>
    @endif

    <section class="panel" aria-label="Test case list">
        @if ($testCases->isEmpty())
            <div class="empty-state">
                <p>No test cases have been added yet.</p>
                <a class="button button--primary" href="{{ route('test-cases.create') }}">Create your first test case</a>
            </div>
        @else
            <div class="table-scroll">
                <table class="data-table">
                    <caption class="sr-only">Test cases</caption>
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Name</th>
                            <th scope="col">Type</th>
                            <th scope="col">Reference ID</th>
                            <th scope="col">Build version</th>
                            <th scope="col"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($testCases as $testCase)
                            <tr>
                                <td>
                                    <a class="table-test-id" href="{{ route('test-cases.show', $testCase) }}">
                                        {{ $testCase->id }}
                                    </a>
                                </td>
                                <td>
                                    <a class="table-title" href="{{ route('test-cases.show', $testCase) }}">
                                        {{ $testCase->name }}
                                    </a>
                                </td>
                                <td>{{ $testCase->test_type }}</td>
                                <td class="table-reference-id">
                                    @if ($testCase->reference_id)
                                        @if ($testCase->referencedTestCase)
                                            <a class="table-reference-link" href="{{ route('test-cases.show', $testCase->referencedTestCase) }}">
                                                {{ $testCase->reference_id }}
                                            </a>
                                        @else
                                            {{ $testCase->reference_id }}
                                        @endif
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ $testCase->build_version ?: '—' }}</td>
                                <td>
                                    <div class="table-actions">
                                        <a class="text-link" href="{{ route('test-cases.edit', $testCase) }}">Edit</a>
                                        <form class="inline-form" action="{{ route('test-cases.destroy', $testCase) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-link text-link--danger" type="submit">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($testCases->hasPages())
                <nav class="pagination" aria-label="Pagination">
                    <span>Showing {{ $testCases->firstItem() }}–{{ $testCases->lastItem() }} of {{ $testCases->total() }}</span>
                    <div class="pagination__actions">
                        @if ($testCases->previousPageUrl())
                            <a class="button button--secondary" href="{{ $testCases->previousPageUrl() }}" rel="prev">Previous</a>
                        @endif
                        @if ($testCases->nextPageUrl())
                            <a class="button button--secondary" href="{{ $testCases->nextPageUrl() }}" rel="next">Next</a>
                        @endif
                    </div>
                </nav>
            @endif
        @endif
    </section>
@endsection
