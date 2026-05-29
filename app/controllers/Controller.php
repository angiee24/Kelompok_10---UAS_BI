<?php
if (!class_exists('Controller')) {
    class Controller {
        public function view($view, $data = [], $layout = 'main') {
            extract($data);
            $viewPath = BASE_PATH . "/app/views/{$view}.php";

            if (!file_exists($viewPath)) {
                die("View {$view} tidak ditemukan di {$viewPath}");
            }

            ob_start();
            require_once $viewPath;
            $content = ob_get_clean();

            if ($layout) {
                $layoutPath = BASE_PATH . "/app/views/layouts/{$layout}.php";
                if (!file_exists($layoutPath)) {
                    die("Layout {$layout} tidak ditemukan di {$layoutPath}");
                }
                require_once $layoutPath;
            } else {
                echo $content;
            }
        }

        public function json($data) {
            header('Content-Type: application/json');
            echo json_encode($data);
            exit;
        }

        public function redirect($url) {
            header('Location: ' . BASE_URL . $url);
            exit;
        }
    }
}