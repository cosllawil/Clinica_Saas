<?php
/** Presentation only. Never use for identifiers, tokens or persisted values. */
final class VisibleText
{
    /** Display only: numeric correlatives use at least eight digits. */
    public static function comprobante($serie, $numero): string
    {
        $serie = (string)($serie ?? '');
        $numero = (string)($numero ?? '');
        if (preg_match('/^[0-9]+$/D', $numero)) {
            $numero = str_pad($numero, 8, '0', STR_PAD_LEFT);
        }
        return trim($serie . '-' . $numero, '-');
    }

    public static function format(?string $value): string
    {
        return str_replace('_', ' ', $value ?? '');
    }
}
