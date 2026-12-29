<?php

declare(strict_types=1);

namespace Modules\AI\Filament\Resources\AiActionProposalResource\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Modules\AI\Adapters\AiActionHandlerRegistry;
use Modules\AI\Enums\AiActionProposalStatusEnum;
use Modules\AI\Filament\Actions\AiActionProposalActions;
use Modules\AI\Models\AiActionProposal;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

/**
 * Proposte dell'AI da confermare: si leggono (anteprima a capo, tipo leggibile) e si
 * confermano o rifiutano. Niente modifica ne' cancellazione: sono il registro di cosa ha
 * proposto l'AI e di chi ha deciso.
 */
class AiActionProposalsTable extends XotBaseResourceTable
{
    /**
     * @return array<int|string, Action|ActionGroup>
     */
    public function getTableActions(): array
    {
        return [
            'view' => ViewAction::make()->iconButton(),
            'confirm' => AiActionProposalActions::confirm(),
            'cancel' => AiActionProposalActions::reject(),
        ];
    }

    /**
     * @return array<int|string, BulkAction>
     */
    public function getTableBulkActions(): array
    {
        return [];
    }

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            // l'anteprima e' cio' che l'admin deve leggere prima di confermare: prima colonna, a capo
            'preview' => TextColumn::make('preview')
                ->limit(220)
                ->wrap()
                ->grow()
                ->searchable(),
            // badge(): etichetta, colore e icona arrivano dall'enum (HasLabel/HasColor/HasIcon).
            'status' => TextColumn::make('status')
                ->badge()
                ->sortable(),
            'type' => TextColumn::make('type')
                ->badge()
                ->color('gray')
                ->formatStateUsing(static fn (mixed $state): string => app(AiActionHandlerRegistry::class)->label(SafeStringCastAction::cast($state)))
                ->searchable(),
            'created_at' => TextColumn::make('created_at')
                ->dateTime('d/m/Y H:i')
                ->sortable(),
            'thread.public_id' => TextColumn::make('thread.public_id')
                ->limit(12)
                ->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('ai::ai_action_proposals.table.empty_heading'))
            ->emptyStateDescription(__('ai::ai_action_proposals.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }

    /**
     * @return array<string, BaseFilter>
     */
    #[Override]
    public function getTableFilters(): array
    {
        return [
            'status' => SelectFilter::make('status')
                ->label(__('ai::ai_action_proposals.filters.status.label'))
                ->options(AiActionProposalStatusEnum::class)
                ->multiple(),
            'type' => SelectFilter::make('type')
                ->label(__('ai::ai_action_proposals.filters.type.label'))
                ->options(static fn (): array => AiActionProposal::query()->distinct()->whereNotNull('type')->orderBy('type')->pluck('type', 'type')->toArray())
                ->multiple(),
        ];
    }
}
