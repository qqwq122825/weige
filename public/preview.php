<?php
require __DIR__.'/../src/bootstrap.php';
startAdmin(); if(empty($_SESSION['admin'])) { header('Location: /login.php'); exit; }
header('Cache-Control: no-store');
$config=pageConfig(true); $preview=true;
require ROOT.'/src/landing.php';
