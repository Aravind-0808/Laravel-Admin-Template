<?php

namespace App\Traits;

trait Searchable
{
    public function scopeSearch($query, string $term, array $columns = [])
    {
        if (empty($columns)) {
            $columns = $this->searchable ?? ['name'];
        }

        return $query->where(function ($q) use ($term, $columns) {
            foreach ($columns as $column) {
                $q->orWhere($column, 'like', "%{$term}%");
            }
        });
    }
}
