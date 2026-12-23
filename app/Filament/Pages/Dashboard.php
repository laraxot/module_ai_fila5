<?php

declare(strict_types=1);

namespace Modules\AI\Filament\Pages;

use Modules\Xot\Filament\Pages\XotBaseDashboard;

<<<<<<< .merge_file_HHSRSI
class Dashboard extends XotBasePage
{
    protected string $view = 'ai::filament.pages.dashboard';

    /** In cima al menu, senza gruppo (il gruppo dedotto dal nome era una chiave vuota: ".navigation"). */
    public static function getNavigationGroup(): \UnitEnum|string|null
    {
        return null;
    }
}
=======
/**
 * Dashboard del pannello AI (Filament `ai/admin`).
 *
 * Estende XotBaseDashboard così non passa da GetTransKey su classe `Dashboard`
 * (chiave vuota `ai::` → file lang `.php` e gruppo `.navigation`).
 *
 * @see Modules/Xot/docs/contracts/get-trans-key-action.md
 * @see Modules/AI/docs/manuals/manuale-utente.md
 */
class Dashboard extends XotBaseDashboard {}
>>>>>>> .merge_file_3u3lID
