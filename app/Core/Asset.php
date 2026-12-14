<?php

declare(strict_types=1);

function assetVersion(string $publicPath): string
{
    $relativePath = ltrim(str_replace('/', DIRECTORY_SEPARATOR, $publicPath), DIRECTORY_SEPARATOR);
    $fullPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . $relativePath;
    $modifiedAt = is_file($fullPath) ? filemtime($fullPath) : false;

    return (string)($modifiedAt ?: 1);
}
