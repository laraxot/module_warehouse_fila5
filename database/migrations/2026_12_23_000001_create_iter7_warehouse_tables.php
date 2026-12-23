<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fusione Inventory + Catalog-articoli -> Warehouse da iTER7
 * (dade1987/gestionale_commesse, permesso dell'autore): articoli,
 * ledger movimenti append-only, kit materiali (Bom semplice).
 * Idempotente e additiva: non tocca Warehouse/Area/Location/
 * StockUnit/StockMovement esistenti. Posizione-furgone: vehicle_id
 * referenzia il modulo Vehicle, senza FK cross-modulo.
 * Nota: module.json richiede Labeling, che non e' nei 19 moduli
 * Fabrino: dichiarato, non inventato (vedi docs/iter7-migration.md).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('articles')) {
            Schema::create('articles', static function (Blueprint $table): void {
                $table->id();
                $table->string('code')->nullable()->unique();
                $table->string('name');
                $table->string('unit', 32)->default('pz');
                $table->unsignedInteger('cost_cents')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->softDeletes();
                $table->index(['name']);
            });
        }

        if (! Schema::hasTable('stock_ledger_entries')) {
            Schema::create('stock_ledger_entries', static function (Blueprint $table): void {
                $table->id();
                $table->foreignId('article_id')->index();
                $table->string('kind', 32)->index();
                $table->decimal('quantity', 14, 3);
                $table->unsignedBigInteger('from_location_id')->nullable()->index();
                $table->unsignedBigInteger('to_location_id')->nullable()->index();
                $table->unsignedBigInteger('vehicle_id')->nullable()->index();
                $table->unsignedBigInteger('work_order_id')->nullable()->index();
                $table->unsignedBigInteger('created_by_user_id')->nullable();
                $table->dateTime('occurred_at')->index();
                $table->text('note')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('material_kits')) {
            Schema::create('material_kits', static function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('material_kit_items')) {
            Schema::create('material_kit_items', static function (Blueprint $table): void {
                $table->id();
                $table->foreignId('material_kit_id')->index();
                $table->foreignId('article_id')->index();
                $table->decimal('quantity', 14, 3)->default(1);
                $table->timestamps();
                $table->unique(['material_kit_id', 'article_id']);
            });
        }

        // La posizione magazzino puo' essere un furgone: riferimento
        // al veicolo sulla tabella posizioni esistente, se presente.
        foreach (['warehouse_locations', 'locations'] as $positions) {
            if (Schema::hasTable($positions) && ! Schema::hasColumn($positions, 'vehicle_id')) {
                Schema::table($positions, static function (Blueprint $table): void {
                    $table->unsignedBigInteger('vehicle_id')->nullable()->index();
                });
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('material_kit_items');
        Schema::dropIfExists('material_kits');
        Schema::dropIfExists('stock_ledger_entries');
        Schema::dropIfExists('articles');
    }
};
