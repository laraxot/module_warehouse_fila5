<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Le chiavi di users sono UUID testuali: una colonna intera che punta a un
 * utente rifiutava ogni scrittura su Postgres. Si allinea il tipo, i valori
 * presenti restano.
 */
return new class extends Migration
{
    /** @var array<string, array<string, bool>> tabella => colonna => puo' essere vuota */
    private const array COLUMNS = [
        'stock_ledger_entries' => ['created_by_user_id' => true],
    ];

    public function up(): void
    {
        foreach (self::COLUMNS as $table => $columns) {
            foreach ($columns as $column => $nullable) {
                if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)
                    || str_contains(Schema::getColumnType($table, $column), 'char')) {
                    continue;
                }
                Schema::table($table, static function (Blueprint $blueprint) use ($column, $nullable): void {
                    $blueprint->string($column, 36)->nullable($nullable)->change();
                });
            }
        }
    }
};
