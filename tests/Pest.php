<?php

use App\Http\Middleware\VerifyCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class)->in('Feature');

uses()
    ->beforeEach(function () {
        $this->withoutMiddleware(VerifyCsrfToken::class);
    })
    ->in('Feature');

