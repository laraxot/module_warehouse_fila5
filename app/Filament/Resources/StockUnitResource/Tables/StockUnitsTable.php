<?php

declare(strict_types=1);

namespace Modules\Warehouse\Filament\Resources\StockUnitResource\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Modules\Warehouse\Enums\AreaTypeEnum;
use Modules\Warehouse\Enums\ContainerTypeEnum;
use Modules\Warehouse\Enums\StockUnitStatusEnum;
use Modules\Warehouse\Models\StockUnit;
use Modules\Xot\Actions\Number\FormatNumberAction;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

class StockUnitsTable extends XotBaseResourceTable
{
    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'code' => TextColumn::make('code')->searchable()->sortable()->copyable(),
            'status' => TextColumn::make('status')->badge()->sortable(),
            'container_type' => TextColumn::make('container_type')->badge(),
            'warehouse.code' => TextColumn::make('warehouse.code')->sortable()->toggleable(),
            'location.code' => TextColumn::make('location.code')->searchable()->sortable(),
            'net_weight_kg' => TextColumn::make('net_weight_kg')->numeric(maxDecimalPlaces: FormatNumberAction::KG_MAX_DECIMALS)->sortable(),
            'subject_type' => TextColumn::make('subject_type')
                ->formatStateUsing(static fn (?string $state): string => $state === null ? '' : class_basename($state))
                ->toggleable(isToggledHiddenByDefault: true),
            'received_at' => TextColumn::make('received_at')->dateTime()->sortable(),
        ];
    }

    public function getTableFilters(): array
    {
        return [
            'status' => SelectFilter::make('status')->options(StockUnitStatusEnum::class)->multiple(),
            'container_type' => SelectFilter::make('container_type')->options(ContainerTypeEnum::class)->multiple(),
            'warehouse_id' => SelectFilter::make('warehouse_id')->relationship('warehouse', 'name'),
            'location_id' => SelectFilter::make('location_id')->relationship('location', 'code')->searchable(),
            'area_type' => SelectFilter::make('area_type')
                ->options(AreaTypeEnum::class)
                ->multiple()
                ->query(static function (Builder $query, array $data): Builder {
                    $types = array_values(array_filter(array_map(
                        static fn (mixed $value): ?AreaTypeEnum => \is_string($value) ? AreaTypeEnum::tryFrom($value) : null,
                        \is_array($data['values'] ?? null) ? $data['values'] : [],
                    )));
                    if ($types !== []) {
                        StockUnit::constrainToAreaTypes($query, ...$types);
                    }

                    return $query;
                }),
            'in_stock' => Filter::make('in_stock')
                ->query(static function (Builder $query): Builder {
                    StockUnit::constrainToInStock($query);

                    return $query;
                })
                ->default(),
        ];
    }

    /**
     * Solo «vedi»: Warehouse non dipende da Labeling (e67fdb7). La riga «print_label» rimasta senza import faceva
     * fallire l'elenco (classe inesistente nel namespace della tabella); la stampa dalla lista va ricollegata dal
     * modulo che integra Labeling, con `PrintLabelTableAction::make()->primaryRecordAction()`.
     */
    public function getTableActions(): array
    {
        return [
            'view' => ViewAction::make(),
        ];
    }

    /**
     * Sul telefono: codice, stato, posizione e peso netto; contenitore, magazzino e data nel dettaglio.
     *
     * @return list<string>
     */
    protected function getTableMobileColumns(): array
    {
        return ['code', 'status', 'location.code', 'net_weight_kg'];
    }

    public function getTableBulkActions(): array
    {
        return [];
    }

    protected function getDefaultTableSortColumn(): ?string
    {
        return 'received_at';
    }

    protected function getDefaultTableSortDirection(): ?string
    {
        return 'desc';
    }
}
