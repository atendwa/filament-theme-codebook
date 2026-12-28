<?php

declare(strict_types=1);

use Atendwa\CodebookTheme\CodebookThemePlugin;
use Atendwa\CodebookTheme\Font;
use Atendwa\CodebookTheme\Look;
use Atendwa\CodebookTheme\Theme;
use Illuminate\Support\Facades\Schema;

it('dresses the login page and the pages behind it', function (): void {
    $login = $this->get('/office/login')->assertOk()->assertSee('codebook.css')->assertSee('codebook.js');

    expect(str_contains((string) $login->getContent(), 'sk-scene'))->toBe(Theme::PICTURE_ON_LOGIN);

    $this->signIn();

    $this->get('/office')->assertOk()->assertSee('codebook.css')->assertSee('id="sk-look"', escape: false);
});

it('starts with the colour and fonts of the panel, until something is saved', function (): void {
    $this->restartWith([CodebookThemePlugin::make()->accent('forest')->fonts(heading: Font::Jost)]);

    $this->get('/office/login')->assertSee('--h-accent:155')->assertSee("--sk-heading:'Jost Variable'", escape: false);

    (new Look('ocean'))->save('office');

    $this->get('/office/login')->assertSee('--h-accent:256')->assertDontSee('--sk-heading');
});

it('refuses a default that is not a colour', function (): void {
    CodebookThemePlugin::make()->accent('red;}');
})->throws(InvalidArgumentException::class, 'is not an accent');

it('works before its table is there', function (): void {
    Schema::drop('codebook_theme_settings');

    $this->get('/office/login')->assertOk()->assertSee('codebook.css');
});
