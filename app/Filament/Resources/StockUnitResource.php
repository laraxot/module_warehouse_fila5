<?php

declare(strict_types=1);

namespace Modules\Warehouse\Filament\Resources;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Warehouse\Filament\Resources\StockUnitResource\Pages\CreateStockUnit;
use Modules\Warehouse\Filament\Resources\StockUnitResource\Pages\EditStockUnit;
use Modules\Warehouse\Filament\Resources\StockUnitResource\Pages\ListStockUnits;
use Modules\Warehouse\Filament\Resources\StockUnitResource\Pages\ViewStockUnit;
use Modules\Warehouse\Filament\Resources\StockUnitResource\RelationManagers\MovementsRelationManager;
use Modules\Warehouse\Models\StockUnit;
use Modules\Xot\Actions\Number\FormatNumberAction;
use Modules\Xot\Filament\Resources\XotBaseResource;

class StockUnitResource extends XotBaseResource
{
    protected static ?string $model = StockUnit::class;

    /**
     * Ricerca globale per codice dell'unità, quello stampato sull'etichetta e letto dallo scanner.
     */
    protected static ?string $recordTitleAttribute = 'code';

    /**
     * @return Builder<Model>
     */
    #[\Override]
    public static function getGlobalSearchEloquentQuery(): Builder
    {
        return parent::getGlobalSearchEloquentQuery()->with(['location']);
    }

    /**
     * @return array<string, string>
     */
    #[\Override]
    public static function getGlobalSearchResultDetails(Model $record): array
    {
        if (! $record instanceof StockUnit) {
            return [];
        }

        return static::globalSearchDetails([
            'status' => $record->status,
            'location.code' => $record->location?->code,
            'net_weight_kg' => app(FormatNumberAction::class)->execute($record->net_weight_kg, FormatNumberAction::KG_MAX_DECIMALS),
        ]);
    }

    #[\Override]
    public static function getRelations(): array
    {
        return [
            MovementsRelationManager::class,
        ];
    }

    #[\Override]
    public static function getPages(): array
    {
        return [
            'index' => ListStockUnits::route('/'),
            'create' => CreateStockUnit::route('/create'),
            'view' => ViewStockUnit::route('/{record}'),
            'edit' => EditStockUnit::route('/{record}/edit'),
        ];
    }
}
