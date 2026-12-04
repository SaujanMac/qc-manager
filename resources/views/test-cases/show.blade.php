@extends('layouts.app')

@section('title', $testCase->name.' | '.config('app.name'))

@section('content')
    <div class="page-header">
        <div>
            <p class="page-kicker">Test case</p>
            <h1 class="page-title">{{ $testCase->name }}</h1>
            <p class="page-description">{{ $testCase->test_type }}</p>
        </div>

        <div class="table-actions">
            <a class="button button--secondary" href="{{ route('test-cases.index') }}">All test cases</a>
            <a class="button button--primary" href="{{ route('test-cases.edit', $testCase) }}">Edit</a>
        </div>
    </div>

    @if (session('status'))
        <div class="status-message" role="status">{{ session('status') }}</div>
    @endif

    <div class="test-case-detail-layout">
        {{-- // Test case details --}}
        <div class="panel panel--flex">
 <dl class="detail-grid panel detail-panel">
        <div class="detail-item">
            <dt class="detail-label">ID</dt>
            <dd class="detail-value">{{ $testCase->id }}</dd>
        </div>
        <div class="detail-item">
            <dt class="detail-label">Reference ID</dt>
            <dd class="detail-value">@if ($testCase->referencedTestCase)
                                            <a class="table-reference-link" href="{{ route('test-cases.show', $testCase->referencedTestCase) }}">
                                                {{ $testCase->reference_id }}
                                            </a>
                                        @else
                                            {{ 'Not provided' }}
                                        @endif
                                        </dd>
        </div>
        <div class="detail-item">
            <dt class="detail-label">Build version</dt>
            <dd class="detail-value">{{ $testCase->build_version ?: 'Not provided' }}</dd>
        </div>
        <div class="detail-item form-field--full">
            <dt class="detail-label">Description</dt>
            <dd class="detail-value">{{ $testCase->description ?: 'No description provided.' }}</dd>
        </div>
        <div class="detail-item form-field--full">
            <dt class="detail-label">Steps to execute</dt>
            <dd class="detail-value">{{ $testCase->steps_to_execute }}</dd>
        </div>
        <div class="detail-item form-field--full">
            <dt class="detail-label">Expected result</dt>
            <dd class="detail-value">{{ $testCase->expected_result }}</dd>
        </div>
    </dl>

        </div>
        {{-- // Connected Test Cases --}}
        <div class="panel--flex">
            <h2 class="panel-title pb-2">Connected test cases</h2>

            @if ($testCase->referencingTestCases->isEmpty())
                <div class="empty-state">
                    <p>No test cases reference this test case.</p>
                </div>
            @else
                <div class="connected-test-case-list" role="list">
                    @foreach ($testCase->referencingTestCases as $referencingTestCase)
                        <div class="connected-test-case-item" role="listitem">
                            <div class="connected-test-case-item__heading">
                                <a class="table-title" href="{{ route('test-cases.show', $referencingTestCase) }}">
                                    {{ $referencingTestCase->name }}
                                </a>
                                <a class="connected-test-case-item__id" href="{{ route('test-cases.show', $referencingTestCase) }}">
                                    {{ $referencingTestCase->id }}
                                </a>
                            </div>
                            <div class="connected-test-case-item__meta">
                                <span>{{ $referencingTestCase->test_type }}</span>
                                <span>Build {{ $referencingTestCase->build_version ?: 'Not provided' }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
    </div>
    </div>
@endsection
