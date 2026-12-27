<?php

declare(strict_types=1);

namespace Modules\Warehouse\Actions\Gateways;

use Modules\Warehouse\Models\StockUnit;
use Modules\Xot\Actions\Gateways\Concerns\ReadsGatewaySchema;
use Modules\Xot\Actions\Number\FormatNumberAction;
use Modules\Xot\Datas\GatewayPolicyData;

/**
 * Operazione proprietaria warehouse.stock_availability (AF-4.2/7.5):
 * "ce l'abbiamo in magazzino/furgone?" per capo e operaio, DTO
 * senza prezzi per costruzione (i prezzi stanno in Billing).
 * Ricerca obbligatoria (minimo 2 caratteri): niente elenco intero
 * del magazzino scaricato sul telefono. Colonne non inventate:
 * etichetta e giacenza devono esistere, altrimenti [].
 * Ruoli e chiavi vietate del payload: configurazione del progetto
 * (GatewayPolicyData, `xra.gateway`); senza ruoli, risposta vuota.
 */
final class WarehouseStockAvailabilityGatewayAction
{
    use ReadsGatewaySchema;

    /**
     * @param  array<string, mixed>  $payload  team_id, user_id, role, query
     * @return array<string, mixed>
     */
    public function execute(array $payload): array
    {
        $teamId = $this->payloadInt($payload, 'team_id');
        $search = $this->allowedSearch($payload);
        $columns = $teamId === null || $search === null ? null : $this->stockColumns();
        if ($teamId === null || $search === null || $columns === null) {
            return [];
        }
        [$labelColumn, $quantityColumn] = $columns;
        $query = StockUnit::query()->where($labelColumn, 'like', '%'.addcslashes($search, '%_\\').'%');
        if (! $this->scopeTenant($query, StockUnit::class, $teamId)) {
            return [];
        }
        $items = [];
        foreach ($query->orderBy($labelColumn)->limit(50)->get() as $unit) {
            $item = $this->item($unit, $labelColumn, $quantityColumn);
            if ($item === null) {
                return [];
            }
            $items[] = $item;
        }

        return ['team_id' => $teamId, 'items' => $items];
    }

    /**
     * Testo da cercare solo con utente, ruolo dichiarato dal progetto, almeno 2 caratteri e nessuna
     * chiave vietata dal progetto nel payload (fail-closed prima del database).
     *
     * @param  array<string, mixed>  $payload
     */
    private function allowedSearch(array $payload): ?string
    {
        $search = $this->payloadString($payload, 'query', 80);
        $policy = GatewayPolicyData::make();
        if ($this->payloadInt($payload, 'user_id') === null || ! $policy->allowsRole($payload)
            || $search === null || mb_strlen($search) < 2 || $policy->hasForbiddenKeys($payload)) {
            return null;
        }

        return $search;
    }

    /** @return array{0: string, 1: string}|null colonne reali di etichetta e giacenza */
    private function stockColumns(): ?array
    {
        $label = $this->column(StockUnit::class, ['name', 'label', 'article_name', 'sku', 'code']);
        $quantity = $this->column(StockUnit::class, ['quantity', 'on_hand', 'available_quantity', 'stock_quantity']);

        return $label === null || $quantity === null ? null : [$label, $quantity];
    }

    /**
     * Riga senza prezzi; null se etichetta o giacenza non sono leggibili (allora tutta la risposta e'
     * vuota, mai dati a meta').
     *
     * @return array{label: string, quantity_label: string, in_stock: bool, location_label: ?string}|null
     */
    private function item(StockUnit $unit, string $labelColumn, string $quantityColumn): ?array
    {
        $label = $this->stringAttribute($unit, [$labelColumn]);
        $quantity = $unit->getAttribute($quantityColumn);
        if ($label === null || ! is_numeric($quantity)) {
            return null;
        }

        return [
            'label' => $label,
            'quantity_label' => app(FormatNumberAction::class)->execute($quantity, 2),
            'in_stock' => (float) $quantity > 0,
            'location_label' => $this->stringAttribute($unit, ['location_name', 'location_label']),
        ];
    }
}
