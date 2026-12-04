@extends('layouts.app')

@section('title', 'Edit Test Case | '.config('app.name'))

@section('content')
    <div class="page-header">
        <div>
            <p class="page-kicker">Test cases</p>
            <h1 class="page-title">Edit test case</h1>
            <p class="page-description">Update the test instructions and expected result.</p>
        </div>
    </div>

    <form class="form-panel" action="{{ route('test-cases.update', $testCase) }}" method="POST">
        @csrf
        @method('PUT')
        @include('test-cases._form')

        <div class="form-actions">
            <a class="button button--secondary" href="{{ route('test-cases.show', $testCase) }}">Cancel</a>
            <button class="button button--primary" type="submit">Save changes</button>
        </div>
    </form>
@endsection
