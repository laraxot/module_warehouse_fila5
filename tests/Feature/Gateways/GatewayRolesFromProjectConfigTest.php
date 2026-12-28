<?php

declare(strict_types=1);

namespace Modules\Warehouse\Tests\Feature\Gateways;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\Warehouse\Actions\Gateways\WarehouseMissingMaterialsGatewayAction;
use Modules\Warehouse\Actions\Gateways\WarehouseStockAvailabilityGatewayAction;
use Modules\Warehouse\Models\StockUnit;
use Modules\Warehouse\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * Ruoli e chiavi vietate sono del progetto ospite (`xra.gateway`), non del modulo. Qui la configurazione di esempio e'
 * quella che prima stava scritta nel trait del modulo per un progetto ospite: con lei gli adapter rispondono come
 * prima, senza rispondono vuoto. StockUnit non ha colonne di giacenza e soglia: il test le aggiunge nella sua
 * transazione, come le avrebbe lo schema di un progetto che le dichiara.
 */
const PROJECT_GATEWAY_CONFIG = [
    'roles' => [
        'owner' => ['titolare', 'admin', 'super_admin'],
        'team_lead' => ['capo_squadra', 'capo'],
        'worker' => ['operaio', 'tecnico'],
    ],
    'forbidden_payload_keys' => ['price', 'price_cents', 'unit_price', 'cost', 'cost_cents', 'margin', 'total',
        'total_cents', 'amount', 'amount_cents', 'hourly_cost', 'salary'],
];

beforeEach(function (): void {
    $connection = (new StockUnit)->getConnectionName();
    Schema::connection($connection)->table('stock_units', function (Blueprint $table): void {
        if (! Schema::connection((new StockUnit)->getConnectionName())->hasColumn('stock_units', 'team_id')) {
            $table->unsignedBigInteger('team_id')->nullable();
        }
        $table->decimal('quantity', 14, 3)->nullable();
        $table->decimal('min_quantity', 14, 3)->nullable();
    });
    $rows = [
        ['team_id' => 1, 'code' => 'VITE-M6', 'quantity' => 2, 'min_quantity' => 10],
        ['team_id' => 1, 'code' => 'VITE-M8', 'quantity' => 50, 'min_quantity' => 10],
        ['team_id' => 2, 'code' => 'VITE-M10', 'quantity' => 1, 'min_quantity' => 10],
    ];
    foreach ($rows as $row) {
        DB::connection($connection)->table('stock_units')->insert($row + [
            'warehouse_id' => 1, 'container_type' => 'box', 'status' => 'pending', 'net_weight_kg' => 0,
        ]);
    }
});

/**
 * @param  array<string, mixed>  $extra
 * @return array<string, mixed>
 */
function gatewayPayload(string $role, array $extra = []): array
{
    return ['team_id' => 1, 'user_id' => 7, 'role' => $role, 'query' => 'vite'] + $extra;
}

test('senza configurazione del progetto nessun ruolo: risposta vuota', function (): void {
    config(['xra.gateway' => null]);

    Assert::assertSame([], (new WarehouseMissingMaterialsGatewayAction)->execute(gatewayPayload('owner')));
    Assert::assertSame([], (new WarehouseStockAvailabilityGatewayAction)->execute(gatewayPayload('operaio')));
});

test('con i ruoli del progetto i materiali mancanti sono solo del suo tenant', function (string $role): void {
    config(['xra.gateway' => PROJECT_GATEWAY_CONFIG]);
    $result = (new WarehouseMissingMaterialsGatewayAction)->execute(gatewayPayload($role));

    Assert::assertSame(1, $result['team_id']);
    Assert::assertIsArray($result['items']);
    Assert::assertSame(['VITE-M6'], array_column($result['items'], 'label'));
})->with(['owner', 'titolare', 'admin', 'super_admin', 'team_lead', 'capo_squadra', 'capo', 'worker', 'operaio', 'tecnico']);

test('con i ruoli del progetto la disponibilita\' cerca nel suo tenant, senza prezzi', function (): void {
    config(['xra.gateway' => PROJECT_GATEWAY_CONFIG]);
    $action = new WarehouseStockAvailabilityGatewayAction;
    $result = $action->execute(gatewayPayload('operaio'));

    Assert::assertIsArray($result['items']);
    Assert::assertSame(['VITE-M6', 'VITE-M8'], array_column($result['items'], 'label'));
    Assert::assertSame([true, true], array_column($result['items'], 'in_stock'));
    Assert::assertSame([], $action->execute(gatewayPayload('operaio', ['unit_price' => 1])));
    Assert::assertSame([], $action->execute(gatewayPayload('Operaio')));
});
