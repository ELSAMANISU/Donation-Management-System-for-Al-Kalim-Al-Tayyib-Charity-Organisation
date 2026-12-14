<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! $this->hasMariaDbCompatibilityDefault()) {
            return;
        }

        DB::statement('ALTER TABLE donations MODIFY expires_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP');
    }

    public function down(): void
    {
        if (! $this->hasMariaDbCompatibilityDefault()) {
            return;
        }

        DB::statement('ALTER TABLE donations MODIFY expires_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP');
    }

    private function hasMariaDbCompatibilityDefault(): bool
    {
        if (! in_array(DB::getDriverName(), ['mysql', 'mariadb'], true) || ! DB::connection()->isMaria()) {
            return false;
        }

        // MariaDB can add both clauses implicitly to the first TIMESTAMP.
        // Leave engines and schemas with the original no-default definition alone.
        $column = DB::selectOne(
            'SELECT COLUMN_TYPE AS column_type, IS_NULLABLE AS is_nullable, COLUMN_DEFAULT AS column_default
             FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?',
            ['donations', 'expires_at'],
        );

        return $column?->column_type === 'timestamp'
            && $column->is_nullable === 'NO'
            && strtolower((string) $column->column_default) === 'current_timestamp()';
    }
};
