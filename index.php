<?php
session_start(); // crea una sesión nueva

//autocarga básico de controladores y modelos
spl_autoload_register(function  ($class) {
    if(file_exists("controllers/$class.php")) {
        require_once "controllers/$class.php";
    } elseif (file_exists("models/$class.php")){
        require_once "models/$class.php";
    }
});


//valores por defecto
$controllerName = isset($_GET['controller']) ? ucfirst($_GET['controller']) . 'Controller' : 'EventoController';
$action = $_GET['action'] ?? 'index';

//verifica si el controlador existe 
if(class_exists($controllerName)) {
    $controller = new $controllerName();

if(method_exists($controller, $action)) {
    $controller->$action();
} else {
    echo "La acción <b>$action</b> no existe en el controlador <b>$controllerName</b>";
}
}else {
    echo "El controlador <b>$controllerName</b> no existe.";
}
?>