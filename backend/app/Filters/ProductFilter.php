<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class ProductFilter
{
    public function apply(Builder $query, array $filters): Builder
    {
        foreach ($filters as $name => $value) {
            if ($value === null || $value === '') {
                continue;
            }

            if (method_exists($this, $name)) {
                $this->$name($query, $value);
            }
        }

        return $query;
    }

    protected function q(Builder $query, string $value): void
    {
        // длинные слова → FULLTEXT, короткие → LIKE
        if (strlen($value) > 3) {
            $query->whereFullText('name', $value);
        } else {
            $query->where('name', 'like', "%{$value}%");
        }
    }

    protected function price_from(Builder $query, $value): void
    {
        $query->where('price', '>=', $value);
    }

    protected function price_to(Builder $query, $value): void
    {
        $query->where('price', '<=', $value);
    }

    protected function category_id(Builder $query, $value): void
    {
        $query->where('category_id', $value);
    }

    protected function in_stock(Builder $query, $value): void
    {
        $query->where('in_stock', (bool)$value);
    }

    protected function rating_from(Builder $query, $value): void
    {
        $query->where('rating', '>=', $value);
    }

    protected function sort(Builder $query, string $value): void
    {
        match ($value) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'rating_desc' => $query->orderBy('rating', 'desc'),
            'newest' => $query->orderBy('created_at', 'desc'),
            default => null,
        };
    }
}