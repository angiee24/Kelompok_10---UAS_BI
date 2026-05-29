<?php

declare(strict_types=1);

 

define('BASE_PATH', dirname(__DIR__));

 

require_once BASE_PATH . '/config/database.php';

 

$db = Database::getInstance()->getConnection();

 

require_once BASE_PATH . '/app/core/app.php';
require_once BASE_PATH . '/app/core/router.php';

 

$router = new Router();

 

require_once BASE_PATH . '/routes/web.php';

 

$uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

 

$router->dispatch($uri, $method);