<?php

declare(strict_types=1);

class Router
{
    private array $routes = [];

    public function get(string $path, string $handler): void
    {
        $this->routes[] = [
            'GET',
            $path,
            $handler
        ];
    }

    public function post(string $path, string $handler): void
    {
        $this->routes[] = [
            'POST',
            $path,
            $handler
        ];
    }

    public function dispatch(string $uri, string $method): void
    {
         
        $uri = parse_url($uri, PHP_URL_PATH);

         
        $base = dirname($_SERVER['SCRIPT_NAME']);

        if ($base !== '/') {

            $uri = substr(
                $uri,
                strlen($base)
            );
        }

         
        if (empty($uri)) {
            $uri = '/';
        }

         
        if ($uri !== '/') {
            $uri = rtrim($uri, '/');
        }

         
        foreach ($this->routes as $route) {

            [$routeMethod, $routePath, $handler] = $route;

             
            if ($routeMethod !== $method) {
                continue;
            }

             
            $pattern = preg_replace(
                '/\{[a-zA-Z_]+\}/',
                '([^/]+)',
                $routePath
            );

            $pattern = '#^' . $pattern . '$#';

             
            if (preg_match($pattern, $uri, $matches)) {

                array_shift($matches);

                [$controllerName, $action] = explode(
                    '@',
                    $handler
                );

                 
                $controllerFile =
                    BASE_PATH .
                    '/app/controllers/' .
                    $controllerName .
                    '.php';

                 
                if (!file_exists($controllerFile)) {

                    die(
                        "Controller file tidak ditemukan: "
                        . $controllerName
                    );
                }

                require_once $controllerFile;

                 
                if (!class_exists($controllerName)) {

                    die(
                        "Controller class tidak ditemukan: "
                        . $controllerName
                    );
                }

                $controller = new $controllerName();

                 
                if (!method_exists($controller, $action)) {

                    die(
                        "Method tidak ditemukan: "
                        . $action
                    );
                }

                 
                call_user_func_array(
                    [$controller, $action],
                    $matches
                );

                return;
            }
        }

         
        http_response_code(404);

        echo '
        <div style="
            font-family:sans-serif;
            text-align:center;
            padding:80px;
        ">
            <h1>404 - Halaman Tidak Ditemukan</h1>

            <p>Route tidak ditemukan.</p>

            <a href="' . BASE_URL . '/">
                Kembali ke Beranda
            </a>
        </div>
        ';
    }
}