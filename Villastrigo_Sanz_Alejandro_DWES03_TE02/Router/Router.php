<?php

class Router {
    private $routes = array();

    public function add($method, $path, $action) {
        $this->routes[$method][$path] = $action;
    }

    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        $basePath = '/dwes03-te-2-2526-avillastrigo/Villastrigo_Sanz_Alejandro_DWES03_TE02';
        
        if (strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }

        if (empty($uri)) { $uri = '/'; }

        if (isset($this->routes[$method][$uri])) {
            $this->callAction($this->routes[$method][$uri], array());
            return;
        }

        if (isset($this->routes[$method])) {
            foreach ($this->routes[$method] as $routePath => $action) {
                $pattern = preg_replace('/\/\{[a-zA-Z0-9_]+\}/', '/([a-zA-Z0-9_]+)', $routePath);
                $pattern = str_replace('/', '\/', $pattern);
                $pattern = '/^' . $pattern . '$/';

                if (preg_match($pattern, $uri, $matches)) {
                    $params = array_slice($matches, 1);
                    $this->callAction($action, $params);
                    return;
                }
            }
        }

        $this->handleError(404, 'URL no válida: Ruta no encontrada en ' . $uri);
    }

    private function callAction($action, $params) {
        $parts = explode('@', $action);
        $controller = $parts[0] . 'Controller';
        $method = $parts[1];
        
        require_once __DIR__ . "/../Controllers/{$controller}.php";

        $controllerInstance = new $controller();
        call_user_func_array(array($controllerInstance, $method), $params);
    }

    private function handleError($code, $message) {
        require_once __DIR__ . '/../Views/JsonView.php';
        $view = new JsonView();
        http_response_code($code);
        $view->render(array('status' => 'error', 'code' => $code, 'message' => $message));
    }
}