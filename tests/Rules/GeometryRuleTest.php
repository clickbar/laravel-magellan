<?php

use Clickbar\Magellan\Data\Geometries\Point;
use Clickbar\Magellan\Rules\GeometryGeojsonRule;

test('will validate any valid geometry', function () {
    $rule = new GeometryGeojsonRule;

    $ruleMessage = null;

    $rule->validate('attribute', [
        'type' => 'Point',
        'coordinates' => [8.12345, 50.12345, 10],
    ], function ($message) use (&$ruleMessage) {
        $ruleMessage = $message;
    });

    expect($ruleMessage)->toBeNull();
});

test('will reject any valid geometry', function () {
    $rule = new GeometryGeojsonRule;

    $ruleMessage = null;

    $rule->validate('attribute', [
        'type' => 'Invalid',
        'coordinates' => [8.12345, 50.12345, 10],
    ], function ($message) use (&$ruleMessage) {
        $ruleMessage = $message;
    });

    expect($ruleMessage)->toBeString();
});

test('will accept only allowed geometries', function () {
    $rule = new GeometryGeojsonRule([Point::class]);

    $ruleMessage = null;

    $rule->validate('attribute', [
        'type' => 'Point',
        'coordinates' => [8.12345, 50.12345, 10],
    ], function ($message) use (&$ruleMessage) {
        $ruleMessage = $message;
    });

    expect($ruleMessage)->toBeNull();
});

test('will reject disallowed geometries', function () {
    $rule = new GeometryGeojsonRule([Point::class]);

    $ruleMessage = null;

    $rule->validate('attribute', [
        'type' => 'LineString',
        'coordinates' => [[8.12345, 50.12345], [9.12345, 51.12345]],
    ], function ($message) use (&$ruleMessage) {
        $ruleMessage = $message;
    });

    expect($ruleMessage)->toBeString();
});

test('will accept valid geometry with custom SRID', function () {
    $rule = new GeometryGeojsonRule(srid: 25832);

    $ruleMessage = null;

    $rule->validate('attribute', [
        'type' => 'Point',
        'coordinates' => [8.12345, 50.12345],
    ], function ($message) use (&$ruleMessage) {
        $ruleMessage = $message;
    });

    expect($ruleMessage)->toBeNull();
});

test('will accept only allowed geometries with custom SRID', function () {
    $rule = new GeometryGeojsonRule([Point::class], srid: 25832);

    $ruleMessage = null;

    $rule->validate('attribute', [
        'type' => 'Point',
        'coordinates' => [8.12345, 50.12345],
    ], function ($message) use (&$ruleMessage) {
        $ruleMessage = $message;
    });

    expect($ruleMessage)->toBeNull();
});

test('will reject geojson with null coordinates instead of throwing', function (array $geojson) {
    $rule = new GeometryGeojsonRule;

    $ruleMessage = null;

    $rule->validate('attribute', $geojson, function ($message) use (&$ruleMessage) {
        $ruleMessage = $message;
    });

    expect($ruleMessage)->toBe('Invalid GeoJSON: Unable to parse the geometry');
})->with([
    'point' => [['type' => 'Point', 'coordinates' => null]],
    'linestring' => [['type' => 'LineString', 'coordinates' => null]],
    'polygon' => [['type' => 'Polygon', 'coordinates' => null]],
    'geometry collection' => [['type' => 'GeometryCollection', 'geometries' => null]],
]);
