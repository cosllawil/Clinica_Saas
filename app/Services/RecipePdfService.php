<?php
declare(strict_types=1);
require_once __DIR__.'/ChromiumPdfService.php';
/** Renderiza la vista autorizada de receta, sin duplicar su HTML. */
final class RecipePdfService
{
    public static function respond(string $html, string $format): void
    {
        $root=__DIR__.'/../../public/assets/';
        $cssFiles=['receta_a4.css','ticket_cita.css','receta_ticket.css','farmacia_ticket.css','farmacia_dispensacion_ticket.css','interconsulta_ticket.css','ficha_afiliacion.css'];
        if($format==='a5') $cssFiles[]='receta_a5.css';
        foreach($cssFiles as $file){
            $css=file_get_contents($root.'css/'.$file);
            if($css===false)throw new RuntimeException('Estilo de impresión no disponible.');
            $html=preg_replace_callback('~<link\b[^>]*href="[^"\s]*/'.preg_quote($file,'~').'(?:\?[^"\s]*)?"[^>]*>~i',static fn()=>'<style>'.$css.'</style>',$html);
        }
        // Mantener la paginación original; no cargar scripts ni recursos por HTTP.
        $html=preg_replace('~<script\b[^>]*\bsrc="[^"]*"[^>]*>\s*</script>~i','',$html);
        $extra='<meta http-equiv="Content-Security-Policy" content="default-src \'none\'; style-src \'unsafe-inline\'; script-src \'unsafe-inline\'; img-src data:;">';
        if($format==='afiliacion'){
            // Mantener el A4 vertical y los estilos originales de la ficha.
            $extra='<meta http-equiv="Content-Security-Policy" content="default-src \'none\'; style-src \'unsafe-inline\' https://cdnjs.cloudflare.com https://fonts.googleapis.com; font-src https://cdnjs.cloudflare.com https://fonts.gstatic.com; img-src data:; script-src \'none\'; connect-src \'none\';">';
            $extra.='<style>@page{size:A4 portrait;margin:0} @media print{html,body{margin:0;padding:0;background:white}.document-page{width:210mm;max-width:100%;box-shadow:none}}</style>';
        }elseif(in_array($format,['a4','a5'],true)){
            if($format==='a4'){
                $extra.='<style>@page{size:A4 landscape;margin:0} .rx-page{width:297mm;height:209.8mm} .rx-measure{width:297mm} .rx-page.rx-oversize{height:auto;min-height:209.8mm}</style>';
            }
            $js=file_get_contents($root.'js/receta_a4.js');
            if($js===false)throw new RuntimeException('Paginación no disponible.');
            $extra.='<script>'.$js.'</script>';
        }else{
            // El alto del rollo depende del contenido real, no de un A4 recortado.
            $extra.='<style>html,body{width:80mm;margin:0;padding:0;background:white;display:block}.ticket-container,main.ticket{box-shadow:none;border-radius:0;margin:0!important}</style><script>window.addEventListener("load",()=>{const el=document.querySelector(".ticket-container, main.ticket");const h=Math.ceil(el.getBoundingClientRect().height*25.4/96)+1;const s=document.createElement("style");s.textContent="@page{size:80mm "+h+"mm;margin:0!important}";document.head.append(s);},{once:true});</script>';
        }
        if(!in_array($format,['a4','a5','afiliacion'],true)){$extra.='<script>'.file_get_contents($root.'js/farmacia_ticket.js').'</script>';}
        $html=str_replace('</head>',$extra.'</head>',$html);
        try{$pdf=ChromiumPdfService::render($html);}
        catch(Throwable $e){error_log('Receta PDF: '.$e->getMessage());http_response_code(503);header('Content-Type: text/plain; charset=UTF-8');echo 'No se pudo generar el PDF. Revise la configuración del navegador del servidor.';return;}
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="documento-'.$format.'.pdf"');
        header('Cache-Control: private, no-store');
        header('X-Content-Type-Options: nosniff');
        echo $pdf;
    }
}
