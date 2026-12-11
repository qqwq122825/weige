<?php
if (!defined('APP_ROUTED')) { http_response_code(404); exit('Not found'); }
require_once __DIR__.'/../src/bootstrap.php';
startAdmin(); if(empty($_SESSION['admin'])) { header('Location: '.backoffice()); exit; }
header('Cache-Control: no-store');
$config=pageConfig(true); $preview=true;
require ROOT.'/src/landing.php';
