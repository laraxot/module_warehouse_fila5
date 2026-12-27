<?php

declare(strict_types=1);

namespace Modules\Warehouse\Actions\Gateways;

use Modules\Warehouse\Actions\Gateways\Concerns\MapsGatewaySchema;
use Modules\Warehouse\Models\StockUnit;

/**
 * Operazione proprietaria warehouse.stock_availability (AF-4.2/7.5):
 * "ce l'abbiamo in magazzino/furgone?" per capo e operaio, DTO
 * senza prezzi per costruzione (i prezzi stanno in Billing).
 * Ricerca obbligatoria (minimo 2 caratteri): niente elenco intero
 * del magazzino scaricato sul telefono. Colonne non inventate:
 * etichetta e giacenza devono esistere, altrimenti [].
 */
final class WarehouseStockAvailabilityGatewayAction
{
    use MapsGatewaySchema;

    /**
     * @param  array<string, mixed>  $payload  team_id, user_id, role, query
     * @return array<string, mixed>
     */
    public function execute(array $payload): array
    {
        $teamId = $this->payloadInt($payload, 'team_id');
        $userId = $this->payloadInt($payload, 'user_id');
        $role = $this->canonicalRole($payload['role'] ?? null);
        $search = $this->payloadString($payload, 'query', 80);
        if ($teamId === null || $userId === null || $role === null
            || $search === null || mb_strlen($search) < 2 || $this->hasPriceKeys($payload)) {
            return [];
        }
        if (! class_exists(StockUnit::class)) {
            return [];
        }
        $labelColumn = $this->column(StockUnit::class, ['name', 'label', 'article_name', 'sku', 'code']);
        $quantityColumn = $this->column(StockUnit::class, ['quantity', 'on_hand', 'available_quantity', 'stock_quantity']);
        if ($labelColumn === null || $quantityColumn === null) {
            return [];
        }
        $query = StockUnit::query()->where($labelColumn, 'like', '%'.addcslashes($search, '%_\\').'%');
        if (! $this->scopeTenant($query, StockUnit::class, $teamId)) {
            return [];
        }
        $items = [];
        foreach ($query->orderBy($labelColumn)->limit(50)->get() as $unit) {
            $label = $this->stringAttribute($unit, [$labelColumn]);
            $quantity = $unit->getAttribute($quantityColumn);
            if ($label === null || ! is_numeric($quantity)) {
                return [];
            }
            $items[] = [
                'label' => $label,
                'quantity_label' => rtrim(rtrim(number_format((float) $quantity, 2, ',', ''), '0'), ','),
                'in_stock' => (float) $quantity > 0,
                'location_label' => $this->stringAttribute($unit, ['location_name', 'location_label']),
            ];
        }

        return ['team_id' => $teamId, 'items' => $items];
    }
}
