<?php
require __DIR__.'/../src/bootstrap.php';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if ($path !== '/' && str_ends_with($path, '/') && $path === backoffice('/')) {
    header('Location: '.backoffice(), true, 308); exit;
}
define('APP_ROUTED', true);
if ($path === backoffice()) {
    startAdmin();
    require __DIR__.(empty($_SESSION['admin']) ? '/login.php' : '/admin.php');
    exit;
}
if ($path === backoffice('/preview')) { require __DIR__.'/preview.php'; exit; }
$action = $_GET['action'] ?? '';
$publicAction = in_array($action, ['form_token','submit'], true);
if (($path === '/api' && $publicAction) || ($path === backoffice('/api') && !$publicAction)) {
    require __DIR__.'/api.php'; exit;
}
if ($path !== '/') { http_response_code(404); header('Content-Type: text/plain; charset=utf-8'); echo 'Not found'; exit; }
accessGate();
header('Cache-Control: private, no-store');
if(($_SERVER['REQUEST_METHOD']??'GET')==='GET' && !str_contains(strtolower(($_SERVER['HTTP_SEC_PURPOSE']??'').' '.($_SERVER['HTTP_PURPOSE']??'')),'prefetch')) {
    try { recordVisit(); } catch(Throwable $e) { error_log('VISIT_STATS: collection unavailable'); }
}
$config=pageConfig(); $preview=false;
require ROOT.'/src/landing.php';
