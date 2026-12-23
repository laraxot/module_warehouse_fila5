<?php

declare(strict_types=1);

namespace Modules\Warehouse\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Articolo di magazzino (materiale fisico). Catalog si divide:
 * articoli e giacenze qui in Warehouse, listini e prezzi di vendita
 * in Billing. Qui solo il costo d'acquisto, per il margine.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7, Catalog/Product)
 * con permesso dell'autore, adattato ai confini Laraxot.
 *
 * @property int $id
 * @property string|null $code
 * @property string $name
 * @property string $unit
 * @property int|null $cost_cents
 * @property bool $is_active
 */
final class Article extends Model
{
    use SoftDeletes;

    protected $table = 'articles';

    /** @var array<int, string> */
    protected $guarded = [];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'deleted_at' => 'datetime'];
    }

    /** @return HasMany<StockLedgerEntry, $this> */
    public function ledgerEntries(): HasMany
    {
        return $this->hasMany(StockLedgerEntry::class);
    }
}
