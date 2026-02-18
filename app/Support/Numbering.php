<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

final class Numbering
{
    public static function next(string $table, string $column, string $prefix, int $pad = 5): string
    {
        $last = DB::table($table)
            ->where($column, 'like', $prefix.'%')
            ->orderBy('id', 'desc')
            ->value($column);

        $next = 1;

        if (is_string($last)) {
            $tail = substr($last, strlen($prefix));
            if (preg_match('/(\d+)$/', $tail, $m) === 1) {
                $next = ((int) $m[1]) + 1;
            }
        }

        return $prefix.str_pad((string) $next, $pad, '0', STR_PAD_LEFT);
    }
}

