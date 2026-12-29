<?php

declare(strict_types=1);

namespace Modules\AI\Filament;

use Filament\Panel;
use Filament\PanelProvider;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('AI_admin')
            ->path('AI/admin')
            ->login()
            ->discoverResources(in: __DIR__.'/Resources', for: 'Modules\\AI\\Filament\\Resources')
            ->discoverPages(in: __DIR__.'/Pages', for: 'Modules\\AI\\Filament\\Pages')
            ->discoverWidgets(in: __DIR__.'/Widgets', for: 'Modules\\AI\\Filament\\Widgets')
            ->discoverClusters(in: __DIR__.'/Clusters', for: 'Modules\\AI\\Filament\\Clusters');
    }
}
