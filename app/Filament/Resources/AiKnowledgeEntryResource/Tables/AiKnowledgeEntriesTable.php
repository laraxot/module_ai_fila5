<?php

declare(strict_types=1);

namespace Modules\AI\Filament\Resources\AiKnowledgeEntryResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Modules\AI\Models\AiKnowledgeEntry;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

class AiKnowledgeEntriesTable extends XotBaseResourceTable
{
    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'id' => IDColumn::make('id')->sortable()->searchable(),
            'collection' => TextColumn::make('collection')
                ->badge()
                ->sortable()
                ->searchable(),
            'question' => TextColumn::make('question')
                ->limit(60)
                ->searchable(),
            'answer' => TextColumn::make('answer')
                ->limit(60)
                ->searchable()
                ->toggleable(isToggledHiddenByDefault: true),
            'is_active' => IconColumn::make('is_active')
                ->boolean()
                ->sortable(),
            'updated_at' => TextColumn::make('updated_at')
                ->dateTime('d/m/Y H:i')
                ->sortable(),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('ai::ai_knowledge_entries.table.empty_heading'))
            ->emptyStateDescription(__('ai::ai_knowledge_entries.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }

    /**
     * @return array<string, BaseFilter>
     */
    #[Override]
    public function getTableFilters(): array
    {
        return [
            'collection' => SelectFilter::make('collection')
                ->label(__('ai::ai_knowledge_entries.filters.collection.label'))
                ->options(static fn (): array => AiKnowledgeEntry::query()->distinct()->whereNotNull('collection')->orderBy('collection')->pluck('collection', 'collection')->toArray())
                ->multiple(),
            'is_active' => TernaryFilter::make('is_active')
                ->label(__('ai::ai_knowledge_entries.filters.is_active.label')),
        ];
    }
}
