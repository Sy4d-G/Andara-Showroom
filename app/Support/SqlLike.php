<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;

class SqlLike
{
    /**
     * Apply a wildcard-safe substring LIKE filter compatible with SQLite and MySQL.
     */
    public static function applyContains(
        Builder $query,
        string $column,
        string $term,
        string $boolean = 'and',
    ): void {
        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term);
        $wrappedColumn = $query->getQuery()->getGrammar()->wrap($column);

        $query->whereRaw("{$wrappedColumn} LIKE ? ESCAPE '\\'", ["%{$escaped}%"], $boolean);
    }
}
