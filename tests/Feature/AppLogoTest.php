<?php

use Illuminate\Support\Facades\Blade;

it('renders the nav logo as the animated circuit-hex svg linking home', function () {
    $html = Blade::render('<x-app-logo />');

    expect($html)
        ->toContain('href="'.route('home').'"')
        ->toContain('aria-label="Kevin Decena site logo"')
        ->toContain('<svg')
        ->toContain('aria-hidden="true"')
        // The running neon trace needs pathLength="100" to loop seamlessly.
        ->toContain('pathLength="100"')
        ->toContain('logo-hex-trace')
        ->toContain('logo-hex-inner')
        ->toContain('dark:stroke-neon-cyan')
        ->not->toContain('>KD</a>');
});

it('ships every logo file the layouts and exports reference', function (string $file) {
    expect(public_path("images/{$file}"))->toBeFile();
})->with(['logo.svg', 'logo-icon.svg', 'logo.ico', 'logo-180.png', 'logo.png', 'logo.webp', 'logo.avif']);
