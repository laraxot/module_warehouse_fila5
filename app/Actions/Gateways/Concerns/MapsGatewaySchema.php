<?php

declare(strict_types=1);

namespace Modules\Warehouse\Actions\Gateways\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

use function Safe\preg_match;

/**
 * Mapping schema-aware fail-closed per gli adapter gateway Fabrino.
 *
 * I modelli proprietari sono reali (censiti), le colonne NON sono
 * inventate: ogni campo viene letto solo se la colonna esiste
 * davvero nella tabella del modello (candidati in ordine). Colonna
 * tenant assente, campo obbligatorio assente o forma sbagliata =
 * risposta vuota/false, che il gateway base mostra "da collegare".
 * Al collaudo sui submodule montati i candidati si riducono alla
 * colonna vera e questa nota si aggiorna con la prova.
 */
trait MapsGatewaySchema
{
    /** @param list<string> $candidates */
    protected function column(string $modelClass, array $candidates): ?string
    {
        // Solo modelli Eloquent: la tabella si chiede al modello, mai a una classe qualsiasi.
        if (! is_a($modelClass, Model::class, true)) {
            return null;
        }
        $table = (new $modelClass)->getTable();
        foreach ($candidates as $candidate) {
            if (Schema::hasColumn($table, $candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    protected function tenantColumn(string $modelClass): ?string
    {
        return $this->column($modelClass, ['team_id', 'tenant_id', 'company_id']);
    }

    /**
     * Filtra per tenant; false se il modello non dichiara il tenant
     * (mai rispondere con dati di un'altra ditta).
     *
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     */
    protected function scopeTenant(Builder $query, string $modelClass, int $teamId): bool
    {
        $column = $this->tenantColumn($modelClass);
        if ($column === null || $teamId < 1) {
            return false;
        }
        $query->where($column, $teamId);

        return true;
    }

    protected function tenantMatches(Model $model, int $teamId): bool
    {
        $column = $this->tenantColumn($model::class);
        if ($column === null) {
            return false;
        }
        $value = $model->getAttribute($column);

        return (is_int($value) && $value === $teamId)
            || (is_string($value) && ctype_digit($value) && (int) $value === $teamId);
    }

    /** @param list<string> $candidates */
    protected function stringAttribute(Model $model, array $candidates): ?string
    {
        foreach ($candidates as $candidate) {
            if (! Schema::hasColumn($model->getTable(), $candidate)) {
                continue;
            }
            $value = $model->getAttribute($candidate);
            if ($value instanceof \BackedEnum) {
                $value = $value->value;
            }
            if (is_string($value) && trim($value) !== '') {
                return trim($value);
            }
        }

        return null;
    }

    /** @param list<string> $candidates */
    protected function intAttribute(Model $model, array $candidates): ?int
    {
        foreach ($candidates as $candidate) {
            if (! Schema::hasColumn($model->getTable(), $candidate)) {
                continue;
            }
            $value = $model->getAttribute($candidate);
            if (is_int($value)) {
                return $value;
            }
            if (is_string($value) && preg_match('/^-?\d+$/', $value) === 1) {
                return (int) $value;
            }
        }

        return null;
    }

    /** @param array<string, mixed> $payload */
    protected function payloadInt(array $payload, string $key): ?int
    {
        $value = $payload[$key] ?? null;
        if (is_int($value) && $value > 0) {
            return $value;
        }
        if (is_string($value) && ctype_digit($value) && (int) $value > 0) {
            return (int) $value;
        }

        return null;
    }

    /** @param array<string, mixed> $payload */
    protected function payloadString(array $payload, string $key, int $max = 1000): ?string
    {
        $value = $payload[$key] ?? null;

        return is_string($value) && trim($value) !== '' && mb_strlen($value) <= $max
            ? trim($value)
            : null;
    }

    /**
     * Ruoli front Fabrino (config/fabrino.php front.roles): valori
     * canonici owner/team_lead/worker piu' sinonimi italiani.
     *
     * @param  array<string, mixed>  $payload
     * @param  list<string>  $allowed
     */
    protected function roleAllowed(array $payload, array $allowed): bool
    {
        $role = $payload['role'] ?? null;
        if (! is_string($role)) {
            return false;
        }
        $canonical = match ($role) {
            'owner', 'titolare', 'admin', 'super_admin' => 'owner',
            'team_lead', 'capo_squadra', 'capo' => 'team_lead',
            'worker', 'operaio', 'tecnico' => 'worker',
            default => null,
        };

        return $canonical !== null && in_array($canonical, $allowed, true);
    }

    protected function canonicalRole(mixed $role): ?string
    {
        return match ($role) {
            'owner', 'titolare', 'admin', 'super_admin' => 'owner',
            'team_lead', 'capo_squadra', 'capo' => 'team_lead',
            'worker', 'operaio', 'tecnico' => 'worker',
            default => null,
        };
    }

    /**
     * Extra e scheda operaio senza prezzi per costruzione (ADR-008):
     * un campo economico nel payload nega tutta la scrittura.
     *
     * @param  array<string, mixed>  $payload
     */
    protected function hasPriceKeys(array $payload): bool
    {
        foreach (['price', 'price_cents', 'unit_price', 'cost', 'cost_cents', 'margin', 'total', 'total_cents', 'amount', 'amount_cents', 'hourly_cost', 'salary'] as $key) {
            if (array_key_exists($key, $payload)) {
                return true;
            }
        }

        return false;
    }
}
