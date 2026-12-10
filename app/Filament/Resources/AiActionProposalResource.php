<?php

declare(strict_types=1);

namespace Modules\AI\Filament\Resources;

use Filament\Widgets\Widget;
use Modules\AI\Filament\Resources\AiActionProposalResource\Pages;
use Modules\AI\Models\AiActionProposal;
use Modules\Xot\Filament\Resources\XotBaseResource;

/**
 * Resource for human review of proposed AI actions before execution.
 *
 * @see Modules/AI/docs/contracts/confirm-ai-action-proposal-action.md
 */
class AiActionProposalResource extends XotBaseResource
{
    protected static ?string $model = AiActionProposal::class;


    /**
     * @return array<class-string<Widget>>
     */
    public static function getHeaderWidgets(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return array_merge(parent::getPages(), [
            'index' => Pages\ListAiActionProposals::route('/'),
            'create' => Pages\CreateAiActionProposal::route('/create'),
            'view' => Pages\ViewAiActionProposal::route('/{record}'),
            'edit' => Pages\EditAiActionProposal::route('/{record}/edit'),
        ]);
    }
}
