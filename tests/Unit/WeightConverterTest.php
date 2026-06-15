<?php

use App\Support\WeightConverter;

test('convert 1000g to kg should be 1', function () {
    expect(WeightConverter::convert(1000, 'g', 'kg'))->toEqual(1.0);
});

test('convert 1000mg to g should be 1', function () {
    expect(WeightConverter::convert(1000, 'mg', 'g'))->toEqual(1.0);
});

test('convert 1kg to g should be 1000', function () {
    expect(WeightConverter::convert(1, 'kg', 'g'))->toEqual(1000.0);
});

test('convert 1000000mg to kg should be 1', function () {
    expect(WeightConverter::convert(1000000, 'mg', 'kg'))->toEqual(1.0);
});

test('same unit returns same value', function () {
    expect(WeightConverter::convert(100, 'kg', 'kg'))->toEqual(100.0);
});

test('is valid unit', function () {
    expect(WeightConverter::isValidUnit('kg'))->toBeTrue();
    expect(WeightConverter::isValidUnit('g'))->toBeTrue();
    expect(WeightConverter::isValidUnit('mg'))->toBeTrue();
    expect(WeightConverter::isValidUnit('oz'))->toBeFalse();
});

test('get valid units returns all supported units', function () {
    $units = WeightConverter::getValidUnits();
    expect($units)->toContain('kg', 'g', 'mg');
});

