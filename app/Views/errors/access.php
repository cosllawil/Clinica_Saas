<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($accessAlert['title'], ENT_QUOTES, 'UTF-8') ?> | CliniSaaS</title>
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/dashboard.css?v=<?= assetVersion('public/assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/validation-modal.css?v=<?= assetVersion('public/assets/css/validation-modal.css') ?>">
    <script defer src="/Clinica_Saas/public/assets/js/access-response.js?v=<?= assetVersion('public/assets/js/access-response.js') ?>"></script>
</head>
<body>
    <form id="access-alert-return" method="get" action="<?= htmlspecialchars($accessAlert['target'], ENT_QUOTES, 'UTF-8') ?>"></form>
    <?php require __DIR__.'/../components/validation_modal.php'; ?>
</body>
</html>
