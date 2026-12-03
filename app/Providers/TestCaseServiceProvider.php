<?php

namespace App\Providers;

use App\Models\TestCase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class TestCaseServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Route::model('test_case', TestCase::class);
    }
}
