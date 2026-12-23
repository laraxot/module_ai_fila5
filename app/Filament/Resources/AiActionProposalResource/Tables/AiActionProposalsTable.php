<?php

declare(strict_types=1);

namespace Modules\AI\Filament\Resources\AiActionProposalResource\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Modules\AI\Adapters\AiActionHandlerRegistry;
use Modules\AI\Filament\Actions\AiActionProposalActions;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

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
<<<<<<< .merge_file_V7ImaQ
        return [
            'view' => ViewAction::make()->iconButton(),
            'confirm' => AiActionProposalActions::confirm(),
            'cancel' => AiActionProposalActions::reject(),
        ];
    }
=======
        $actions = parent::getTableActions();

        $actions['confirm'] = Action::make('confirm')
            ->label(\trans_string('ai::action_proposal.actions.confirm'))
            ->icon('heroicon-o-check-circle')
            ->color('success')
            ->requiresConfirmation()
            ->visible(
                static fn (AiActionProposal $record): bool => $record->status->canBeConfirmed()
            )
            ->action(function (AiActionProposal $record): void {
                app(ConfirmAiActionProposalAction::class)->execute($record, (string) Auth::id());
            });

        $actions['cancel'] = Action::make('cancel')
            ->label(\trans_string('ai::action_proposal.actions.cancel'))
            ->icon('heroicon-o-x-circle')
            ->color('danger')
            ->requiresConfirmation()
            ->visible(
                static fn (AiActionProposal $record): bool => $record->status->canBeCancelled()
            )
            ->action(function (AiActionProposal $record): void {
                app(CancelAiActionProposalAction::class)->execute($record);
            });
>>>>>>> .merge_file_ttIplB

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
}
