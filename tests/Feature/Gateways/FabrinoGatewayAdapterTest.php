<?php

declare(strict_types=1);

/**
 * Adapter gateway Fabrino Warehouse: fail-closed prima del database.
 * I casi con dati veri (due ditte, due operai) vanno provati sui
 * submodule montati su zorin prima di accendere le env.
 */

use Modules\Warehouse\Actions\Gateways\WarehouseMissingMaterialsGatewayAction;

test('materiali senza tenant restano da collegare, mai niente manca inventato', function (): void {
    expect((new WarehouseMissingMaterialsGatewayAction)->execute([]))->toBe([]);
});
