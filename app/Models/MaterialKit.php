<?php

declare(strict_types=1);

namespace Modules\Warehouse\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Kit materiali: elenco semplice di articoli per un lavoro tipo
 * (es. kit posa cartongesso). E' la parte utile di Bom per
 * l'artigiano; distinte industriali e Production restano fuori.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7, Modules/Bom) con
 * permesso dell'autore, adattato ai confini Laraxot (Warehouse).
 *
 * @property int $id
 * @property string $name
 * @property bool $is_active
 */
final class MaterialKit extends Model
{
    protected $table = 'material_kits';

    /** @var array<int, string> */
    protected $guarded = [];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    /** @return HasMany<MaterialKitItem, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(MaterialKitItem::class);
    }
}
