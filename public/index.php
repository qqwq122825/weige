<?php
require __DIR__.'/../src/bootstrap.php';
accessGate();
header('Cache-Control: private, no-store');
$config=pageConfig(); $preview=false;
require ROOT.'/src/landing.php';
