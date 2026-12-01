<?php

namespace App\Support;

use Illuminate\Support\Str;

class Slugger
{
    /**
     * Ensure a unique slug for the given model class, ignoring $ignoreId.
     */
    public static function unique(string $modelClass, string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: Str::random(8);
        $slug = $base;
        $i = 1;

        while ($modelClass::withTrashed()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $base.'-'.(++$i);
        }

        return $slug;
    }
}
