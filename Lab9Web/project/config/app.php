<?php
/**
 * Konfigurasi umum aplikasi.
 * BASE_PATH dihitung otomatis, misal: /Lab9Web/project
 * sehingga link & aset tetap benar walau URL di-rewrite (.htaccess).
 */
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
define('BASE_PATH', $basePath);
define('APP_NAME', 'Aplikasi CRUD Modular');
