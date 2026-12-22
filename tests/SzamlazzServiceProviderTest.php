<?php

use Illuminate\Support\ServiceProvider;
use Netipar\Szamlazz\Facades\Szamlazz as SzamlazzFacade;
use Netipar\Szamlazz\Szamlazz;
use Netipar\Szamlazz\SzamlazzServiceProvider;

it('merges the default configuration', function () {
    expect(config('szamlazzhu'))
        ->toHaveKeys(['agent_key', 'username', 'password', 'url'])
        ->and(config('szamlazzhu.url'))->toBe('https://www.szamlazz.hu/szamla/');
});

it('publishes the configuration file with the documented tag', function () {
    $paths = ServiceProvider::pathsToPublish(SzamlazzServiceProvider::class, 'szamlazzhu-config');

    expect(array_values($paths))->toBe([config_path('szamlazzhu.php')]);
});

it('resolves the facade to the package class', function () {
    expect(SzamlazzFacade::getFacadeRoot())->toBeInstanceOf(Szamlazz::class);
});
