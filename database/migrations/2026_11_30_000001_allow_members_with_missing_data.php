<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The association's records have members whose national ID, mobile or birth
     * date is unknown. The first two are unique, so "unknown" must be NULL: only
     * one member could hold a 0. Each column keeps the type it has (the live
     * table was hand-edited) and is altered only where it is still NOT NULL.
     */
    public function up(): void
    {
        foreach (['ssn', 'mobile_no', 'birthdate'] as $column) {
            $current = DB::table('information_schema.COLUMNS')
                ->where('TABLE_SCHEMA', DB::getDatabaseName())
                ->where('TABLE_NAME', 'subscribers')
                ->where('COLUMN_NAME', $column)
                ->first(['COLUMN_TYPE as type', 'IS_NULLABLE as nullable']);

            if ($current && $current->nullable === 'NO') {
                DB::statement("ALTER TABLE subscribers MODIFY `{$column}` {$current->type} NULL");
            }
        }
    }

    public function down(): void {}
};
