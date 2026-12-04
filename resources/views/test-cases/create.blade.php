@extends('layouts.app')

@section('title', 'Create Test Case | '.config('app.name'))

@section('content')
    <div class="page-header">
        <div>
            <p class="page-kicker">Test cases</p>
            <h1 class="page-title">Create test case</h1>
            <p class="page-description">Add the details your team needs to run this test.</p>
        </div>
    </div>

    <form class="form-panel" action="{{ route('test-cases.store') }}" method="POST">
        @csrf
        @include('test-cases._form')

        <div class="form-actions">
            <a class="button button--secondary" href="{{ route('test-cases.index') }}">Cancel</a>
            <button class="button button--primary" type="submit">Create test case</button>
        </div>
    </form>
@endsection
