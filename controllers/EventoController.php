<?php 
require_once __DIR__ . '/../models/Evento.php';


class EventoController {
    //muestra vista principal del calendario
    public function index() {
        require __DIR__ . '/../views/eventos/index.php';
}

//feed JSON
public function feed() {
    header('Content-Type: application/json');
    $eventoModel = new Evento();
    $eventos = $eventoModel->getAll();

    $result = [];
    foreach ($eventos as $e) {
        $result[] = [
            'id'=> $e['id'],
            'title'=> $e['titulo'],
            'start'=> $e['start_datetime'],
            'end'=> $e['end_datetime'],
            'allDay'=> (bool)$e['all_day']
            ];
        }
        echo json_encode($result);
    }


//crear evento
public function create() {
    if (!isset($_SESSION['usuario'])) {
        header('Location: index.php?controller=auth&action=login');
        exit;
    } 
    
    $eventoModel = new Evento();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];    
    $descripcion = $_POST['descripcion'];  
    $start = $_POST['start_datetime'];
    $end = $_POST['end_datetime'];    
    $all_day = isset($_POST['all_day']) ? 1 : 0 ;  
    $created_by = $_SESSION['usuario']['id'];  

    $eventoModel->create($titulo, $descripcion, $start, $end, $all_day, $created_by);
    header('Location: index.php');
    exit;
}
    $fecha = $_GET['date'] ?? '';
    require __DIR__ . '/../views/eventos/create.php';

    }

    //Editar evento(solo admin)
    public function edit() {
        if (!isset($_SESSION['usuario']) || $_SESSION['usuario'] ['rol'] !== 'admin') {
            die("No tienes permisos para editar eventos.");
        }

        $eventoModel = new Evento();
        $id = $_GET["id"] ?? null;
        $evento = $eventoModel->find($id);

        if (!$evento){
            die("Evento no encontrado.");
        }
         if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titulo = $_POST['titulo'];
            $descripcion = $_POST['descripcion'];
            $start = $_POST['start_datetime'];
            $end = $_POST['end_datetime'];
            $all_day = isset($_POST['all_day']) ? 1 : 0;
        
            $eventoModel->update($id, $titulo, $descripcion, $start, $end, $all_day);
            header('Location: index.php');
            exit;
        }
        require __DIR__ . '/../views/eventos/edit.php';
    }

    //eliminar evento(solo admin)

    public function delete() {
        if (!isset($_SESSION['usuario']) || $_SESSION ['usuario'] ['rol'] !== 'admin'){
        die("No tienes permisos para eliminar eventos.");
        }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['id'] ?? null;
        $eventoModel = new Evento ();
        $eventoModel->delete($id);
        header('Location: index.php');
        exit;
        }
    }
    //detalle de evento (opcional)

    public function detalle (){
        $id = $_GET['id'] ?? null;
        $eventoModel = new Evento ();
        $evento = $eventoModel->find($id);
        if (!$evento) die("Evento no encontrado");
        require __DIR__ . '/../views/eventos/show.php';
}
}