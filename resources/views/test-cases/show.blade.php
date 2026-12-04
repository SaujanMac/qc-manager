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

    <dl class="detail-grid panel detail-panel">
        <div class="detail-item">
            <dt class="detail-label">Reference ID</dt>
            <dd class="detail-value">{{ $testCase->reference_id ?: 'Not provided' }}</dd>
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
@endsection
