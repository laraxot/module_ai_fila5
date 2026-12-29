<?php

declare(strict_types=1);

namespace Modules\AI\Filament\Resources\AiProspectResource\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

/**
 * Dettaglio di AiProspectResource, con gli stessi campi del form: senza questa classe la pagina di dettaglio era vuota.
 *
 * Gli indirizzi web restano testo e non link: li scrive una fonte esterna.
 */
class AiProspectInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        return [
            'name' => TextEntry::make('name'),
            'status' => TextEntry::make('status')->badge(),
            'domain' => TextEntry::make('domain'),
            'website' => TextEntry::make('website')->placeholder('—'),
            'source' => TextEntry::make('source')->placeholder('—'),
            'source_url' => TextEntry::make('source_url')->placeholder('—'),
            'source_at' => TextEntry::make('source_at')->dateTime('d/m/Y H:i')->placeholder('—'),
            'city' => TextEntry::make('city')->placeholder('—'),
            'region' => TextEntry::make('region')->placeholder('—'),
            'country_code' => TextEntry::make('country_code')->placeholder('—'),
            'industry' => TextEntry::make('industry')->placeholder('—'),
            'phone' => TextEntry::make('phone')->placeholder('—'),
            'summary' => TextEntry::make('summary')->placeholder('—')->columnSpanFull(),
        ];
    }
}
