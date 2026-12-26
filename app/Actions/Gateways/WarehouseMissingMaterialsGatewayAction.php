<?php

declare(strict_types=1);

namespace Modules\Warehouse\Actions\Gateways;

use Modules\Warehouse\Actions\Gateways\Concerns\MapsGatewaySchema;
use Modules\Warehouse\Models\StockUnit;

/**
 * Operazione proprietaria warehouse.missing_materials: magazzino
 * unico Warehouse (Inventory fuso qui), DTO senza prezzi. Mancante
 * solo se StockUnit dichiara giacenza e soglia minima e la
 * giacenza e' sotto soglia: senza soglia dichiarata [] (sezione
 * nascosta), mai "niente manca" inventato. Il fabbisogno per
 * commessa sta in WorkOrderMaterial (WorkOrder): qui solo stock.
 */
final class WarehouseMissingMaterialsGatewayAction
{
    use MapsGatewaySchema;

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function execute(array $payload): array
    {
        $teamId = $this->payloadInt($payload, 'team_id');
        $userId = $this->payloadInt($payload, 'user_id');
        $role = $this->canonicalRole($payload['role'] ?? null);
        if ($teamId === null || $userId === null || $role === null) {
            return [];
        }
        if (! class_exists(StockUnit::class)) {
            return [];
        }
        $quantityColumn = $this->column(StockUnit::class, ['quantity', 'on_hand', 'available_quantity', 'stock_quantity']);
        $minimumColumn = $this->column(StockUnit::class, ['min_quantity', 'minimum_quantity', 'reorder_point', 'safety_stock']);
        $labelColumn = $this->column(StockUnit::class, ['name', 'label', 'article_name', 'sku', 'code']);
        if ($quantityColumn === null || $minimumColumn === null || $labelColumn === null) {
            return [];
        }
        $query = StockUnit::query()->whereColumn($quantityColumn, '<', $minimumColumn);
        if (! $this->scopeTenant($query, StockUnit::class, $teamId)) {
            return [];
        }
        $items = [];
        foreach ($query->orderBy('id')->limit(200)->get() as $unit) {
            $label = $this->stringAttribute($unit, [$labelColumn]);
            if ($label === null) {
                return [];
            }
            $quantity = $unit->getAttribute($quantityColumn);
            $locationLabel = $this->stringAttribute($unit, ['location_name', 'location_label']);
            if ($locationLabel === null && method_exists($unit, 'location')) {
                $location = $unit->getRelationValue('location');
                if (is_object($location) && method_exists($location, 'getAttribute')) {
                    $value = $location->getAttribute('name') ?? $location->getAttribute('label');
                    $locationLabel = is_string($value) && trim($value) !== '' ? trim($value) : null;
                }
            }
            $items[] = [
                'label' => $label,
                'quantity_label' => is_numeric($quantity) ? 'rimasti '.rtrim(rtrim(number_format((float) $quantity, 2, ',', ''), '0'), ',') : null,
                'location_label' => $locationLabel,
            ];
        }

        return ['team_id' => $teamId, 'items' => $items];
    }
}
