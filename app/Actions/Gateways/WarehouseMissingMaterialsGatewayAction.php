<?php

declare(strict_types=1);

namespace Modules\Warehouse\Actions\Gateways;

use Illuminate\Database\Eloquent\Model;
use Modules\Warehouse\Models\StockUnit;
use Modules\Xot\Actions\Gateways\Concerns\ReadsGatewaySchema;
use Modules\Xot\Actions\Number\FormatNumberAction;
use Modules\Xot\Datas\GatewayPolicyData;

/**
 * Operazione proprietaria warehouse.missing_materials: magazzino
 * unico Warehouse (Inventory fuso qui), DTO senza prezzi. Mancante
 * solo se StockUnit dichiara giacenza e soglia minima e la
 * giacenza e' sotto soglia: senza soglia dichiarata [] (sezione
 * nascosta), mai "niente manca" inventato. Il fabbisogno per
 * commessa sta in WorkOrderMaterial (WorkOrder): qui solo stock.
 * Ruoli riconosciuti: configurazione del progetto (GatewayPolicyData,
 * `xra.gateway.roles`); senza, nessun ruolo e risposta vuota.
 */
final class WarehouseMissingMaterialsGatewayAction
{
    use ReadsGatewaySchema;

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function execute(array $payload): array
    {
        $teamId = $this->payloadInt($payload, 'team_id');
        $userId = $this->payloadInt($payload, 'user_id');
        // fail-closed prima del database: senza tenant, utente e ruolo dichiarato dal progetto non si tocca lo schema
        if ($teamId === null || $userId === null || ! GatewayPolicyData::make()->allowsRole($payload)) {
            return [];
        }
        $columns = $this->stockColumns();
        if ($columns === null) {
            return [];
        }
        [$quantityColumn, $minimumColumn, $labelColumn] = $columns;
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
            $items[] = [
                'label' => $label,
                'quantity_label' => $this->quantityLabel($unit->getAttribute($quantityColumn)),
                'location_label' => $this->locationLabel($unit),
            ];
        }

        return ['team_id' => $teamId, 'items' => $items];
    }

    /**
     * Colonne reali di StockUnit per giacenza, soglia minima ed etichetta; null se una manca
     * (sezione nascosta, mai un «niente manca» inventato).
     *
     * @return array{0: string, 1: string, 2: string}|null
     */
    private function stockColumns(): ?array
    {
        $quantity = $this->column(StockUnit::class, ['quantity', 'on_hand', 'available_quantity', 'stock_quantity']);
        $minimum = $this->column(StockUnit::class, ['min_quantity', 'minimum_quantity', 'reorder_point', 'safety_stock']);
        $label = $this->column(StockUnit::class, ['name', 'label', 'article_name', 'sku', 'code']);

        return $quantity === null || $minimum === null || $label === null ? null : [$quantity, $minimum, $label];
    }

    /** «rimasti 12,5» nella lingua dell'utente; null se la giacenza non e' un numero. */
    private function quantityLabel(mixed $quantity): ?string
    {
        if (! is_numeric($quantity)) {
            return null;
        }

        return __('warehouse::gateway.missing_materials.remaining', [
            'quantity' => app(FormatNumberAction::class)->execute($quantity, 2),
        ]);
    }

    private function locationLabel(StockUnit $unit): ?string
    {
        $label = $this->stringAttribute($unit, ['location_name', 'location_label']);
        if ($label !== null) {
            return $label;
        }
        $location = $unit->getRelationValue('location');
        if (! $location instanceof Model) {
            return null;
        }
        $value = $location->getAttribute('name') ?? $location->getAttribute('label');

        return is_string($value) && trim($value) !== '' ? trim($value) : null;
    }
}
