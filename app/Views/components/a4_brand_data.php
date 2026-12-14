<?php
$localImage = static function ($path, string $directory): string {
    // Admitir las rutas locales guardadas por Médicos y las rutas relativas.
    $path=trim(str_replace('\\','/',(string)$path));
    if ($path==='' || preg_match('~[\x00-\x1F\x7F]~', $path) || str_contains($path, '://')) return '';
    $root=realpath(__DIR__.'/../../../public');
    $allowed=$root ? realpath($root.'/'.$directory) : false;
    if (!$root || !$allowed) return '';
    $relative=ltrim($path,'/');
    foreach (['Clinica_Saas/public/','public/','Clinica_Saas/'] as $prefix) {
        if (str_starts_with($relative,$prefix)) { $relative=substr($relative,strlen($prefix)); break; }
    }
    if (!str_starts_with($relative,$directory.'/')) return '';
    $file=realpath($root.'/'.$relative);
    if (!$file || !str_starts_with($file,$allowed.DIRECTORY_SEPARATOR) || !is_file($file) || !is_readable($file) || filesize($file)>8*1024*1024) return '';
    $type=(new finfo(FILEINFO_MIME_TYPE))->file($file);
    if (!in_array($type,['image/png','image/jpeg','image/webp','image/gif'],true)) return '';
    $bytes=file_get_contents($file);
    return $bytes===false?'':'data:'.$type.';base64,'.base64_encode($bytes);
};
$logo=$localImage($marcaReceta['logo_path']??'', 'uploads');
if (!$logo) $logo=$localImage('/Clinica_Saas/public/assets/img/LogoLogin.png','assets/img');
$brand=preg_split('/\s+/u',trim((string)$receta['clinica']),-1,PREG_SPLIT_NO_EMPTY);
$last=count($brand)>1?array_pop($brand):'';
$first=implode(' ',$brand);
$ubicacionReceta=implode(' - ', array_filter([trim((string)($marcaReceta['departamento'] ?? '')), trim((string)($marcaReceta['distrito'] ?? ''))], static fn($value) => $value !== ''));
$icon=static function(string $name): string {
    $paths=[
        'envelope'=>'<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 6 9 7 9-7"/>',
        'location-dot'=>'<path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
        'phone'=>'<path d="M7 3H4c-1 0-2 1-1 4 2 7 7 12 14 14 3 1 4 0 4-1v-3l-5-2-2 2a14 14 0 0 1-7-7l2-2-2-5Z"/>',
        'clipboard-list'=>'<rect x="5" y="4" width="14" height="18" rx="2"/><rect x="9" y="2" width="6" height="4" rx="1"/><path d="M9 10h6M9 14h6M9 18h6"/>',
        'calendar-days'=>'<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 2v6m10-6v6M3 10h18M7 14h2m3 0h2m3 0h2M7 17h2m3 0h2"/>',
        'clock'=>'<circle cx="12" cy="12" r="9"/><path d="M12 6v6l4 2"/>',
        'user'=>'<circle cx="12" cy="7" r="4"/><path d="M4 21v-3a8 8 0 0 1 16 0v3Z"/>',
        'id-card'=>'<rect x="2" y="5" width="20" height="14" rx="2"/><circle cx="8" cy="10" r="2"/><path d="M5 16v-1a3 3 0 0 1 6 0v1m3-6h5m-5 4h5"/>',
        'folder'=>'<path d="M3 6h7l2 2h9v12H3Z"/>',
        'square-plus'=>'<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M12 7v10M7 12h10"/>',
        'stethoscope'=>'<path d="M5 3v6a5 5 0 0 0 10 0V3m-12 0h4m6 0h4M10 14v3a4 4 0 0 0 8 0v-2"/><circle cx="18" cy="12" r="3"/>',
        'briefcase-medical'=>'<rect x="3" y="7" width="18" height="14" rx="2"/><path d="M8 7V3h8v4m-4 4v6m-3-3h6"/>',
        'pills'=>'<path d="M5 20a5 5 0 0 1-1-8l8-8a5 5 0 0 1 7 7l-8 8a5 5 0 0 1-6 1ZM8 8l8 8"/>',
        'layer-group'=>'<path d="m12 3 10 5-10 5L2 8l10-5Zm-10 9 10 5 10-5M2 16l10 5 10-5"/>',
        'file-lines'=>'<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6M9 12h6M9 16h6"/>',
        'shield-check'=>'<path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/>',
        'wallet'=>'<rect x="3" y="5" width="18" height="15" rx="2"/><path d="M3 8h15m3 4h-5a2 2 0 0 0 0 4h5"/><path d="M16 14h.01"/>',
        'folder-open'=>'<path d="M3 19V6h7l2 2h8v3M3 19l3-8h16l-3 8Z"/>',
        'user-round-cog'=>'<circle cx="10" cy="7" r="4"/><path d="M3 21v-3a7 7 0 0 1 10-6"/><circle cx="18" cy="17" r="3"/><path d="M18 12v2m0 6v2m-5-5h2m6 0h2m-8.5-3.5 1.4 1.4m4.2 4.2 1.4 1.4m0-7-1.4 1.4m-4.2 4.2-1.4 1.4"/>',
        'ticket'=>'<path d="M3 5h18v5a2 2 0 0 0 0 4v5H3v-5a2 2 0 0 0 0-4Z"/><path d="M13 8h.01M13 12h.01M13 16h.01"/>',
        'file-text'=>'<path d="M5 3h9l5 5v13H5Z M14 3v5h5M9 12h6m-6 4h6"/>',
        'badge-check'=>'<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>',
        'circle-info'=>'<circle cx="12" cy="12" r="10"/><path d="M12 11v6m0-10v.1"/>'
    ];
    return '<svg class="rx-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.($paths[$name]??'').'</svg>';
};
