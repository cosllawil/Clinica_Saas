<?php
declare(strict_types=1);

final class CatalogSearchFilters
{
    public static function read(array $query): array
    {
        $read = static fn(string $key): string => is_string($query[$key] ?? null) ? trim($query[$key]) : '';
        $filters = ['codigo' => $read('codigo'), 'descripcion' => $read('descripcion')];
        $hasCriteria = $filters['codigo'] !== '' || $filters['descripcion'] !== '';
        return [$filters, $hasCriteria, $hasCriteria ? $read('search') : ''];
    }

    // Columns are fixed by the calling controller, never supplied by the request.
    public static function apply(string &$where, array &$params, array $filters, string $search, string $code, array $descriptions): void
    {
        if ($filters['codigo'] === '' && $filters['descripcion'] === '') {
            $where .= ' AND 1=0';
            return;
        }
        if ($filters['codigo'] !== '') {
            $where .= " AND $code LIKE :filter_code";
            $params[':filter_code'] = '%' . $filters['codigo'] . '%';
        }
        foreach (['filter_desc' => [$filters['descripcion'], $descriptions], 'quick' => [$search, array_merge([$code], $descriptions)]] as $prefix => [$value, $columns]) {
            if ($value === '') continue;
            $parts = [];
            foreach ($columns as $index => $column) {
                $key = ':' . $prefix . $index;
                $parts[] = "$column LIKE $key";
                $params[$key] = '%' . $value . '%';
            }
            $where .= ' AND (' . implode(' OR ', $parts) . ')';
        }
    }
}
