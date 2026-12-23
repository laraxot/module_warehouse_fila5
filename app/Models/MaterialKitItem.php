<?php

declare(strict_types=1);

namespace Modules\Warehouse\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Riga di kit materiali: articolo e quantita'.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7, Bom/BomItem) con
 * permesso dell'autore, adattato ai confini Laraxot (Warehouse).
 *
 * @property int $id
 * @property int $material_kit_id
 * @property int $article_id
 * @property string $quantity
 */
final class MaterialKitItem extends Model
{
    protected $table = 'material_kit_items';

    /** @var array<int, string> */
    protected $guarded = [];

    /** @return BelongsTo<MaterialKit, $this> */
    public function kit(): BelongsTo
    {
        return $this->belongsTo(MaterialKit::class, 'material_kit_id');
    }

    /** @return BelongsTo<Article, $this> */
    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }
}
