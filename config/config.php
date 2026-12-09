<?php
declare(strict_types=1);

define('APP_NAME', 'Tienda de Abarrotes');
// Se puede cambiar sin tocar el código con la variable de entorno APP_BASE_URL.
define('BASE_URL', getenv('APP_BASE_URL') ?: 'http://localhost/sistema_abarrotes/');

date_default_timezone_set('America/La_Paz');
