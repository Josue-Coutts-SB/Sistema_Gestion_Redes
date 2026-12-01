<?php

use Dotenv\Dotenv;
use Slim\Factory\AppFactory;

// Autoloader generado por Composer
$autoloadFile = __DIR__ . '/../vendor/autoload.php';

if (!file_exists($autoloadFile)) {
    http_response_code(500);
    echo "<h1>Error: Dependencias no instaladas</h1>";
    echo "<p>Por favor ejecuta <code>composer install</code> en la raíz del proyecto para descargar Slim 4 y las dependencias.</p>";
    exit;
}

require $autoloadFile;

// Cargar variables de entorno desde .env si existe
if (file_exists(__DIR__ . '/../.env')) {
    $dotenv = Dotenv::createImmutable(__DIR__ . '/..');
    $dotenv->safeLoad();
}

/**
 * Detecta el prefijo de ruta base para soportar tanto `php -S -t public` como
 * despliegues en subcarpetas bajo Apache/XAMPP (con o sin `/public` en la URL).
 */
function detectBasePath(): string
{
    $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $scriptDir = '';

    if ($scriptName !== '' && str_ends_with($scriptName, '/index.php')) {
        $scriptDir = rtrim(dirname($scriptName), '/');
        if ($scriptDir === '.') {
            $scriptDir = '';
        }
    }

    if ($scriptDir !== '' && ($requestPath === $scriptDir || str_starts_with($requestPath, $scriptDir . '/'))) {
        return $scriptDir;
    }

    if ($scriptDir !== '' && str_ends_with($scriptDir, '/public')) {
        $rootDir = substr($scriptDir, 0, -strlen('/public'));
        if ($rootDir !== '' && ($requestPath === $rootDir || str_starts_with($requestPath, $rootDir . '/'))) {
            return $rootDir;
        }
    }

    return '';
}

$basePath = detectBasePath();
define('APP_BASE_PATH', $basePath);

// Crear la instancia de la aplicación Slim 4
$app = AppFactory::create();
if ($basePath !== '') {
    $app->setBasePath($basePath);
}

// Ajustar basePath cuando se ejecuta desde una subcarpeta en Apache (ej. XAMPP)
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
if ($scriptDir !== '/' && $scriptDir !== '.' && $scriptDir !== '') {
    $app->setBasePath(rtrim($scriptDir, '/'));
}

// Middleware para parsear cuerpos de peticiones JSON y formularios (POST / PUT)
$app->addBodyParsingMiddleware();

// Middleware de Enrutamiento
$app->addRoutingMiddleware();

// Middleware de Manejo de Errores
$displayErrors = filter_var($_ENV['APP_DEBUG'] ?? true, FILTER_VALIDATE_BOOLEAN);
$errorMiddleware = $app->addErrorMiddleware($displayErrors, true, true);

// Habilitar cabeceras CORS para facilitar pruebas con APIs
$app->add(function ($request, $handler) {
    $response = $handler->handle($request);
    return $response
        ->withHeader('Access-Control-Allow-Origin', '*')
        ->withHeader('Access-Control-Allow-Headers', 'X-Requested-With, Content-Type, Accept, Origin, Authorization')
        ->withHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, PATCH, OPTIONS');
});

// Registrar Rutas Web (Vistas con Bootstrap 5) y Rutas API (REST)
(require __DIR__ . '/../routes/web.php')($app);
(require __DIR__ . '/../routes/api.php')($app);

// Ejecutar la aplicación
$app->run();
