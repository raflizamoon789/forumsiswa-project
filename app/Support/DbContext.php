<?php

namespace App\Support;

use Closure;
use Illuminate\Support\Facades\DB;

/**
 * Menjalankan callback dalam DB::transaction() sambil menitipkan identitas pelaku
 * dan jenis aksi ke trigger lewat session variable MySQL. Variabel selalu di-reset.
 */
class DbContext
{
    public static function run(?int $actorId, ?string $action, Closure $callback): mixed
    {
        $mysql = in_array(DB::getDriverName(), ['mysql', 'mariadb'], true);

        try {
            return DB::transaction(function () use ($actorId, $action, $callback, $mysql) {
                if ($mysql) {
                    DB::statement('SET @audit_actor = ' . ($actorId === null ? 'NULL' : (int) $actorId));
                    DB::statement('SET @audit_action = ?', [$action]);
                }
                return $callback();
            });
        } finally {
            if ($mysql) {
                DB::statement('SET @audit_actor = NULL, @audit_action = NULL');
            }
        }
    }
}
