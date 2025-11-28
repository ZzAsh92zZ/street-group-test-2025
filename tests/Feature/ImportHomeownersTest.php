<?php

use App\Models\Homeowner;
use App\Imports\Homeowners;

it('creates homeowners', function () {
    $homeowner = Homeowner::factory()->create([
        'title' => 'Mr',
        'initial' => null,
        'first_name' => 'John',
        'last_name' => 'Doe'
    ]);

    expect($homeowner)->toBeInstanceOf(Homeowner::class)
        ->and($homeowner->title)->toBe('Mr')
        ->and($homeowner->initial)->toBeNull()
        ->and($homeowner->first_name)->toBe('John')
        ->and($homeowner->last_name)->toBe('Doe');

});

// Spot check some homeowners that should have been inserted
it('creates homeowners from file', function () {
    (new Homeowners())->import(storage_path('app/private/homeowners.csv'));

    $homeowner = Homeowner::where('first_name', 'John')->where('last_name', 'Doe')->first();
    expect($homeowner)->toBeInstanceOf(Homeowner::class)
        ->and($homeowner->title)->toBe('Mr')
        ->and($homeowner->initial)->toBeNull()
        ->and($homeowner->first_name)->toBe('John')
        ->and($homeowner->last_name)->toBe('Doe');

    $homeowners = Homeowner::where('last_name', 'Bloggs')->get();
    assert($homeowners->count() === 2);
    expect($homeowners->first()->title)->toBe('Dr')
        ->and($homeowners->last()->title)->toBe('Mrs')
        ->and($homeowners->first()->first_name)->toBe('Joe')
        ->and($homeowners->first()->last_name)->toBe('Bloggs')
        ->and($homeowners->last()->first_name)->toBeNull()
        ->and($homeowners->last()->last_name)->toBe('Bloggs');
});
