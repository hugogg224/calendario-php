<?php 
require_once __DIR__ .'/../config/database.php';

class Evento{
    private $pdo;

    public function __construct(){
        $this->pdo = getDBConnection();
    }

    //obtener todos los eventos
    public function getAll(){
        $stmt = $this->pdo->prepare("SELECT * FROM eventos");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //obtener evento por id
    public function find($id){
        $stmt = $this->pdo->prepare("SELECT * FROM eventos WHERE id = :id");
        $stmt -> execute (['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //crear evento

    public function create ($titulo, $descripcion, $start_datetime, $end_datetime, $all_day, $created_by){
        $stmt = $this->pdo->prepare("
            INSERT INTO eventos(titulo, descripcion, start_datetime, end_datetime, all_day, created_by)
            VALUES (:titulo, :descripcion, :start_datetime, :end_datetime, :all_day, :created_by)
        ");
        return $stmt->execute([
            'titulo'=> $titulo,
            'descripcion'=> $descripcion,
            'start_datetime'=> $start_datetime,
            'end_datetime'=> $end_datetime,
            'all_day'=> $all_day,
            'created_by'=> $created_by
        ]);
    } 


    //actualizar evento
    public function update($id, $titulo, $descripcion, $start_datetime, $end_datetime, $all_day) {
        $stmt = $this ->pdo ->prepare("
        UPDATE eventos SET titulo=:titulo, descripcion=:descripcion, start_datetime=:start_datetime,
        end_datetime=:end_datetime, all_day=:all_day WHERE id=:id
     "); 
     return $stmt -> execute([
        'id' => $id,
        'titulo' => $titulo,
        'descripcion'=> $descripcion,
        'start_datetime'=> $start_datetime,
        'end_datetime'=> $end_datetime,
        'all_day'=> $all_day
     ]);
    }

    //eliminar evento
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM eventos WHERE id=:id");
        return $stmt->execute(["id"=> $id]);
    }
}