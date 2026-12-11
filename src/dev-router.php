<?php
// Router for PHP's local development server; production uses Nginx try_files.
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$assets = realpath(__DIR__.'/../public/assets');
$file = realpath(__DIR__.'/../public'.$path);
if ($assets && $file && str_starts_with($file, $assets.DIRECTORY_SEPARATOR) && is_file($file)) return false;
require __DIR__.'/../public/index.php';
