<header class="site-header">
    <div class="site-header__inner">
        <a class="site-brand" href="{{ url('/') }}">{{ config('app.name', 'QC Manager') }}</a>

        <div class="site-header__actions">
            <nav class="site-nav" aria-label="Main navigation">
                <a class="site-nav__link" href="{{ url('/') }}">Home</a>
                <a class="site-nav__link" href="{{ route('test-cases.index') }}">Test Cases</a>
            </nav>

            <button class="theme-toggle" type="button" data-theme-toggle>
                Use dark theme
            </button>
        </div>
    </div>
</header>
