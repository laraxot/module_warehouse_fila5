<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Modules\Warehouse\Enums\StockUnitStatusEnum;
use Modules\Warehouse\Filament\Resources\LocationResource;
use Modules\Warehouse\Filament\Resources\StockUnitResource;
use Modules\Warehouse\Models\Location;
use Modules\Warehouse\Models\StockUnit;
use Modules\Warehouse\Tests\TestCase;
use Modules\Xot\Tests\Support\GlobalSearchProbe;
use Modules\Xot\Tests\Support\GlobalSearchProbeUser;

uses(TestCase::class);

/*
 * Ricerca globale del magazzino: unità per codice (con stato, posizione e peso), posizioni per codice o descrizione.
 * Vedi Modules/Xot/docs/wiki/filament-panel-features.md (Ricerca globale).
 */

beforeEach(function (): void {
    app()->setLocale('it');
    // Le unita' nascono nella ditta di chi le crea: chi cerca deve essere della stessa.
    Auth::setUser(new GlobalSearchProbeUser(['id' => 1, 'current_team_id' => 1]));
});

it('finds a stock unit by code, with status, location and net weight', function (): void {
    $location = Location::factory()->create(['code' => 'L-'.Str::upper(Str::random(6))]);
    $unit = StockUnit::factory()->create([
        'code' => 'SU-TEST-'.Str::upper(Str::random(6)),
        'status' => StockUnitStatusEnum::STORED,
        'location_id' => $location->getKey(),
        'net_weight_kg' => '1200.000',
    ]);
    StockUnit::factory()->create();

    $results = GlobalSearchProbe::search(StockUnitResource::class, 'warehouse::admin', $unit->code);

    expect($results)->toHaveCount(1)
        ->and($results[0]->title)->toBe($unit->code)
        ->and($results[0]->url)->toContain('/stock-units/'.$unit->id)
        ->and($results[0]->details)->toBe([
            'Stato' => StockUnitStatusEnum::STORED->getLabel(),
            'Posizione' => $location->code,
            'Peso netto (kg)' => '1.200',
        ]);
});

it('finds a location by code or description', function (): void {
    $suffix = Str::upper(Str::random(6));
    $location = Location::factory()->create(['code' => 'LOC-'.$suffix, 'name' => 'Baia '.$suffix]);

    foreach (['LOC-'.$suffix, 'Baia '.$suffix] as $term) {
        $results = GlobalSearchProbe::search(LocationResource::class, 'warehouse::admin', $term, ['viewAny', 'view', 'update']);

        expect($results)->toHaveCount(1)
            ->and($results[0]->title)->toBe('LOC-'.$suffix)
            ->and($results[0]->url)->toContain('/locations/'.$location->id)
            ->and($results[0]->details)->toBe(['Area' => $location->area->name, 'Descrizione' => 'Baia '.$suffix]);
    }
});

it('does not search stock units for a user who cannot list them', function (): void {
    $unit = StockUnit::factory()->create();

    expect(GlobalSearchProbe::search(StockUnitResource::class, 'warehouse::admin', $unit->code, ['view']))->toBe([]);
});
