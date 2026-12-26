<?php

declare(strict_types=1);

namespace Modules\Warehouse\Filament\Resources\LocationResource\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Modules\Warehouse\Actions\GetLocationLoadKgAction;
use Modules\Warehouse\Models\Location;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;
use Modules\Xot\Actions\Number\FormatNumberAction;

class LocationInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        return [
            'area.warehouse.name' => TextEntry::make('area.warehouse.name'),
            'area.name' => TextEntry::make('area.name'),
            'code' => TextEntry::make('code'),
            'name' => TextEntry::make('name'),
            'x' => TextEntry::make('x')->numeric(maxDecimalPlaces: 2),
            'y' => TextEntry::make('y')->numeric(maxDecimalPlaces: 2),
            'max_weight_kg' => TextEntry::make('max_weight_kg')->numeric(maxDecimalPlaces: FormatNumberAction::KG_MAX_DECIMALS),
            'load_kg' => TextEntry::make('load_kg')
                ->state(static fn (Location $record): float => app(GetLocationLoadKgAction::class)->execute($record))
                ->numeric(maxDecimalPlaces: FormatNumberAction::KG_MAX_DECIMALS),
            'is_active' => IconEntry::make('is_active')->boolean(),
        ];
    }
}
