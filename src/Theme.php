<?php

declare(strict_types=1);

namespace Atendwa\CodebookTheme;

final class Theme
{
    public const string ID = 'codebook';

    public const string NAME = 'Codebook';

    public const string PACKAGE = 'atendwa/filament-theme-codebook';

    public const string DESCRIPTION = 'A textbook: squared paper, white sheets and a highlighter';

    public const string SWATCH = 'linear-gradient(#dcd8f3 1px, #0000 0) 0 4px / 6px 6px, linear-gradient(90deg, #dcd8f3 1px, #0000 0) 4px 0 / 6px 6px, #fff';

    public const float HUE = 280;

    public const float STRENGTH = .17;

    /**
     * Whether the login page has the picture of the error pages behind it. One that stands beside the form is only for errors.
     */
    public const bool PICTURE_ON_LOGIN = false;
}
