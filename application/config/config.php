<?php
// para iniciar o reanudar una sesión PHP.
session_start();
//Configurar la zona horaria: Establece la zona horaria predeterminada.
date_default_timezone_set("America/Bogota");
//configura el programa para que utilice las convenciones del español de Colombia en todos los aspectos relacionados
// con la localización
setLocale(LC_ALL, "es_CO");
/**
 * Configuration
 *
 * For more info about constants please @see http://php.net/manual/en/function.define.php
 */
define('ENVIRONMENT', 'development');

if (ENVIRONMENT == 'development' || ENVIRONMENT == 'dev') {
    error_reporting(E_ALL);
    ini_set("display_errors", 1);
}

define('URL_PUBLIC_FOLDER', 'public');
define('URL_PROTOCOL', '//');
define('URL_DOMAIN', $_SERVER['HTTP_HOST']);
define('URL_SUB_FOLDER', str_replace(URL_PUBLIC_FOLDER, '', dirname($_SERVER['SCRIPT_NAME'])));
define('URL', URL_PROTOCOL . URL_DOMAIN . URL_SUB_FOLDER);
/**
 * Configuration for: Database
 * This is the place where you define your database credentials, database type etc.
 */
define('DB_TYPE', 'mysql');
define('DB_HOST', 'localhost');
define('DB_NAME', 'hierba');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8');