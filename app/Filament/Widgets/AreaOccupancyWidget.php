<?php

declare(strict_types=1);

namespace Modules\Warehouse\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Reactive;
use Modules\Warehouse\Actions\GetAreaOccupancyAction;
use Modules\Warehouse\Models\Area;
use Modules\Xot\Actions\Number\FormatNumberAction;
use Modules\Xot\Filament\Widgets\XotBaseStatsOverviewWidget;

/**
 * Occupazione delle aree attive: carico / portata e percentuale, colore per fascia.
 * Sulla mappa riceve il magazzino selezionato (`warehouseId`); in dashboard mostra tutte le aree.
 * Una query sola per tutte le aree (`withLoadKg()`), anche con il polling.
 * Numeri nella lingua dell'utente (FormatNumberAction): totali in kg interi, percentuale con un decimale.
 */
class AreaOccupancyWidget extends XotBaseStatsOverviewWidget
{
    #[Reactive]
    public ?int $warehouseId = null;

    protected ?string $pollingInterval = '60s';

    /** Solo chi può vedere le aree (permesso `area.viewAny`). */
    public static function canView(): bool
    {
        return Gate::allows('viewAny', Area::class);
    }

    protected function getHeading(): ?string
    {
        return static::trans('heading');
    }

    /**
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        $occupancy = app(GetAreaOccupancyAction::class);
        $number = app(FormatNumberAction::class);

        $query = Area::query()->with('warehouse')->withLoadKg()->where('is_active', true);
        if ($this->warehouseId !== null) {
            $query->where('warehouse_id', $this->warehouseId);
        }

        return $query
            ->orderBy('warehouse_id')
            ->orderBy('code')
            ->get()
            ->map(static function (Area $area) use ($occupancy, $number): Stat {
                $data = $occupancy->execute($area);
                $percentage = $data->percentage();
                $level = $data->level();

                $value = $percentage === null
                    ? static::trans('value_kg', false, ['load' => $number->execute($data->loadKg)])
                    : static::trans('value_pct', false, ['pct' => $number->percentage($percentage)]);

                $description = $data->maxKg === null
                    ? static::trans('unbounded', false, ['load' => $number->execute($data->loadKg)])
                    : static::trans('load_of_max', false, ['load' => $number->execute($data->loadKg), 'max' => $number->execute($data->maxKg)]);

                return Stat::make($area->warehouse->code.' · '.$area->code.' — '.$area->name, $value)
                    ->description($description)
                    ->descriptionIcon($level->getIcon())
                    ->color($level->getColor());
            })
            ->values()
            ->all();
    }
}
