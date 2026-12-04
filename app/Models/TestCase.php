<?php

namespace App\Models;

use Database\Factories\TestCaseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'id',
    'name',
    'description',
    'reference_id',
    'test_type',
    'steps_to_execute',
    'expected_result',
    'build_version',
])]
class TestCase extends Model
{
    public $incrementing = false;

    protected $keyType = 'string';

    /** @use HasFactory<TestCaseFactory> */
    use HasFactory;

    public function referencedTestCase(): BelongsTo
    {
        return $this->belongsTo(self::class, 'reference_id');
    }

    public function referencingTestCases(): HasMany
    {
        return $this->hasMany(self::class, 'reference_id', 'id');
    }
}
