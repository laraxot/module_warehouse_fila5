<?php

declare(strict_types=1);

namespace Modules\Warehouse\Tests\Feature\Gateways;

use Modules\Warehouse\Actions\Gateways\WarehouseStockAvailabilityGatewayAction;
use PHPUnit\Framework\TestCase;

/** Fail-closed prima del database; casi con dati veri su zorin. */
final class WarehouseStockAvailabilityFailClosedTest extends TestCase
{
    public function test_search_required_and_price_keys_denied(): void
    {
        $action = new WarehouseStockAvailabilityGatewayAction;
        self::assertSame([], $action->execute(['team_id' => 1, 'user_id' => 2, 'role' => 'worker', 'query' => 'a']));
        self::assertSame([], $action->execute(['team_id' => 1, 'user_id' => 2, 'role' => 'worker', 'query' => 'vite', 'price_cents' => 10]));
        self::assertSame([], $action->execute(['team_id' => 1, 'user_id' => 2, 'role' => 'sconosciuto', 'query' => 'vite']));
    }
}
