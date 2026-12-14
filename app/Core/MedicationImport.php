<?php
declare(strict_types=1);

/** Reads the first worksheet or CSV using the catalog's database column names. */
final class MedicationImport
{
    private const COLUMNS = ['med_CodMed','med_Nombre','med_FormaFarmaceutica','med_Presen','med_Concen','med_Costo','stock_minimo'];

    public static function rows(string $path, string $extension): Generator
    {
        $source = match ($extension) {
            'csv' => self::csv($path),
            'xlsx', 'xlsm' => self::xlsx($path),
            default => throw new InvalidArgumentException('Formato inválido. Utilice XLSX, XLSM o CSV.'),
        };
        $positions = null;
        foreach ($source as $row) {
            if ($positions === null) {
                $positions = [];
                foreach ($row as $i=>$cell) {
                    $name = strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string)$cell)));
                    foreach (self::COLUMNS as $field) {
                        if ($name === strtolower($field)) {
                            if (isset($positions[$field])) throw new InvalidArgumentException('Encabezado duplicado: '.$field);
                            $positions[$field] = $i;
                        }
                    }
                }
                foreach (array_slice(self::COLUMNS, 0, 6) as $field) {
                    if (!isset($positions[$field])) throw new InvalidArgumentException('Falta la columna '.$field.'. Revise la plantilla de medicamentos.');
                }
                continue;
            }
            if (!array_filter($row, static fn($v)=>trim((string)$v)!=='')) continue;
            $mapped = [];
            foreach ($positions as $field=>$i) $mapped[$field] = $row[$i] ?? '';
            // Optional stock column defaults to zero for new records; existing stock is preserved by caller when absent.
            yield $mapped;
        }
        if ($positions === null) throw new InvalidArgumentException('El archivo debe contener encabezados.');
    }

    private static function csv(string $path): Generator
    {
        $handle = fopen($path, 'rb');
        if (!$handle) throw new InvalidArgumentException('No se pudo leer el CSV.');
        try {
            $sample = fgets($handle);
            if ($sample === false) return;
            $counts = [';'=>substr_count($sample,';'), ','=>substr_count($sample,','), "\t"=>substr_count($sample,"\t")];
            arsort($counts); $delimiter = (string)array_key_first($counts);
            rewind($handle);
            while (($row = fgetcsv($handle, 0, $delimiter, '"', '')) !== false) yield $row;
        } finally { fclose($handle); }
    }

    private static function xlsx(string $path): Generator
    {
        if (!class_exists('ZipArchive') || !function_exists('simplexml_load_string')) throw new InvalidArgumentException('Habilite las extensiones ZIP y SimpleXML de PHP para importar Excel.');
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) throw new InvalidArgumentException('El archivo Excel no es válido.');
        try {
            $ns = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
            $read = static function(string $name, bool $required = true) use ($zip, $ns) {
                $stat = $zip->statName($name);
                if (!$stat) { if (!$required) return null; throw new InvalidArgumentException('No se encontró la primera hoja del Excel.'); }
                if ($stat['size'] > 64*1024*1024) throw new InvalidArgumentException('La hoja Excel supera el tamaño permitido.');
                $raw = $zip->getFromName($name);
                if ($raw === false || stripos($raw,'<!DOCTYPE') !== false) throw new InvalidArgumentException('Contenido Excel inválido.');
                $xml = simplexml_load_string($raw, 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
                if ($xml === false) throw new InvalidArgumentException('No se pudo leer el contenido Excel.');
                $xml->registerXPathNamespace('x', $ns);
                return $xml;
            };
            $shared = [];
            $strings = $read('xl/sharedStrings.xml', false);
            if ($strings) foreach ($strings->xpath('//x:si') ?: [] as $item) {
                $item->registerXPathNamespace('x',$ns);
                $shared[] = implode('',array_map(static fn($v)=>(string)$v,$item->xpath('.//x:t') ?: []));
            }
            $sheet = $read('xl/worksheets/sheet1.xml');
            foreach ($sheet->xpath('//x:sheetData/x:row') ?: [] as $row) {
                $row->registerXPathNamespace('x',$ns);
                $values = [];
                foreach ($row->xpath('./x:c') ?: [] as $cell) {
                    if (!preg_match('/^[A-Z]+/', (string)$cell['r'], $m)) continue;
                    $index = 0;
                    foreach (str_split($m[0]) as $char) $index = $index*26 + ord($char)-64;
                    $cell->registerXPathNamespace('x',$ns);
                    $type = (string)$cell['t'];
                    $raw = (string)($cell->children($ns)->v ?? '');
                    if ($type === 'inlineStr') $raw = implode('',array_map(static fn($v)=>(string)$v,$cell->xpath('.//x:t') ?: []));
                    elseif ($type === 's') $raw = $shared[(int)$raw] ?? '';
                    $values[$index-1] = $raw;
                }
                if ($values) yield $values;
            }
        } finally { $zip->close(); }
    }
}
