<?php
class Router {
    public function handle($action) {
        list($controllerName, $method) = explode('-', $action);
        require_once "Controllers/$controllerName.php";
        $controller = new $controllerName();
        $controller->$method();
    }
}
