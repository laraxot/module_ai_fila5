<?php

declare(strict_types=1);

namespace Modules\AI\Filament\Pages;

use Modules\Xot\Filament\Pages\XotBasePage;

class Dashboard extends XotBasePage
{
    protected string $view = 'ai::filament.pages.dashboard';

    /** In cima al menu, senza gruppo (il gruppo dedotto dal nome era una chiave vuota: ".navigation"). */
    public static function getNavigationGroup(): \UnitEnum|string|null
    {
        return null;
    }
}
