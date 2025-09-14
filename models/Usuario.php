<?php 
require_once __DIR__ . '/../config/database.php';

class Usuario {
    private $pdo;

    public function __construct(){
        $this->pdo = getDBConnection();
    }

    //busca usuario por email
   public function findByEmail($email){
    $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE email = :email");
    $stmt->execute(['email'=> $email]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
      
      //crear nuevo usuario
    public function create($nombre, $email, $password, $rol = 'estudiante'){
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $this->pdo->prepare("INSERT INTO usuarios(nombre, email, password_hash, rol)
        VALUES (:nombre, :email, :password_hash, :rol)");
        return $stmt ->execute([
            'nombre' => $nombre,
            'email' => $email,
            'password_hash' => $password_hash,
            'rol' => $rol
        ]);
    }

    //verificar login
    public function verifyPassword($email, $password){
        $user = $this ->findByEmail($email);
        if($user && password_verify($password, $user['password_hash'])) {
            return $user;
        }
        return false;
    }
}