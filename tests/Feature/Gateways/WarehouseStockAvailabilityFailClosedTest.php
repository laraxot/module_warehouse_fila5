<?php

declare(strict_types=1);

use Modules\Warehouse\Actions\Gateways\WarehouseStockAvailabilityGatewayAction;
use Modules\Warehouse\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/** Fail-closed prima del database, con ruoli e chiavi vietate dichiarati come li dichiara un progetto. */
test('ricerca obbligatoria, chiavi vietate e ruoli non dichiarati negano', function (): void {
    config(['xra.gateway' => ['roles' => ['worker' => ['operaio']], 'forbidden_payload_keys' => ['price_cents']]]);
    $action = new WarehouseStockAvailabilityGatewayAction;

    Assert::assertSame([], $action->execute(['team_id' => 1, 'user_id' => 2, 'role' => 'worker', 'query' => 'a']));
    Assert::assertSame([], $action->execute(['team_id' => 1, 'user_id' => 2, 'role' => 'worker', 'query' => 'vite', 'price_cents' => 10]));
    Assert::assertSame([], $action->execute(['team_id' => 1, 'user_id' => 2, 'role' => 'sconosciuto', 'query' => 'vite']));
});
