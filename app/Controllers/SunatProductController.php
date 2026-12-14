<?php
declare(strict_types=1);
require_once __DIR__.'/AuthenticatedDashboardController.php';
require_once __DIR__.'/../Core/Database.php';
require_once __DIR__.'/../Services/SunatProductCatalog.php';
final class SunatProductController extends AuthenticatedDashboardController {
    public function search(): void {
        header('Content-Type: application/json; charset=UTF-8');
        if(empty($_SESSION['clinica_id'])||empty($_SESSION['sede_id'])) {http_response_code(403);echo json_encode(['results'=>[]]);return;}
        try {echo json_encode((new SunatProductCatalog(Database::connection()))->search(is_string($_GET['q']??null)?$_GET['q']:'',(int)($_GET['page']??1)),JSON_THROW_ON_ERROR);}
        catch(Throwable $e){error_log('Catálogo SUNAT: '.$e->getMessage());http_response_code(503);echo json_encode(['results'=>[],'message'=>'Catálogo SUNAT no disponible.']);}
    }
}
