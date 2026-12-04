@extends('layouts.app')

@section('content')
    <section class="welcome-panel" aria-labelledby="welcome-heading">
        <p class="page-kicker">QUALITY MANAGEMENT</p>
        <h1 id="welcome-heading">{{ config('app.name', 'QC Manager') }}</h1>
        <p class="page-description">Create, organize, and review your test cases.</p>
        <a class="button button--primary" href="{{ route('test-cases.index') }}">View test cases</a>
    </section>
@endsection
