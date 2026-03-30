<?php

test('domain does not depend on laravel')
    ->expect('Domain')
    ->not->toUse('Illuminate')
    ->not->toUse('App\Models');

test('application does not depend on infrastructure')
    ->expect('Application')
    ->not->toUse('Infrastructure')
    ->not->toUse('Illuminate');

test('value objects are immutable')
    ->expect('Domain\ValueObject')
    ->toBeReadonly();
