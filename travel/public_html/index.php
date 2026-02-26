<?php
ob_start();
session_start();

define('ROOT', __DIR__);
define('APP_PATH', ROOT . '/app');
define('UPLOAD_PATH', ROOT . '/public/uploads');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once ROOT . '/config/database.php';
require_once APP_PATH . '/core/Session.php';
require_once APP_PATH . '/core/App.php';

// Автозагрузка моделей 
spl_autoload_register(function ($class) {
    $prefix = 'App\\Models\\';
    $base_dir = APP_PATH . '/models/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) require $file;
});

try {
    $app = new App\Core\App($pdo);
    $app->run();
} catch (Exception $e) {
    echo "<h1>Application Error</h1>";
    echo "<pre>" . $e->getMessage() . "\n" . $e->getTraceAsString() . "</pre>";
}

ob_end_flush();