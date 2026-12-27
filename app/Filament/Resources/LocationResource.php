<?php

declare(strict_types=1);

namespace Modules\Warehouse\Filament\Resources;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Warehouse\Filament\Resources\LocationResource\Pages\CreateLocation;
use Modules\Warehouse\Filament\Resources\LocationResource\Pages\EditLocation;
use Modules\Warehouse\Filament\Resources\LocationResource\Pages\ListLocations;
use Modules\Warehouse\Models\Location;
use Modules\Xot\Filament\Resources\XotBaseResource;

class LocationResource extends XotBaseResource
{
    protected static ?string $model = Location::class;

    /**
     * Ricerca globale per codice della posizione (es. `IN-01A`) o per la sua descrizione.
     */
    protected static ?string $recordTitleAttribute = 'code';

    /**
     * @return list<string>
     */
    #[\Override]
    public static function getGloballySearchableAttributes(): array
    {
        return ['code', 'name'];
    }

    /**
     * @return Builder<Model>
     */
    #[\Override]
    public static function getGlobalSearchEloquentQuery(): Builder
    {
        return parent::getGlobalSearchEloquentQuery()->with(['area']);
    }

    /**
     * @return array<string, string>
     */
    #[\Override]
    public static function getGlobalSearchResultDetails(Model $record): array
    {
        if (! $record instanceof Location) {
            return [];
        }

        return static::globalSearchDetails([
            'area.name' => $record->area->name,
            'name' => $record->name,
        ]);
    }

    #[\Override]
    public static function getRelations(): array
    {
        return [];
    }

    #[\Override]
    public static function getPages(): array
    {
        return [
            'index' => ListLocations::route('/'),
            'create' => CreateLocation::route('/create'),
            'edit' => EditLocation::route('/{record}/edit'),
        ];
    }
}
