<?php 
require_once __DIR__ . '/config/database.php';

$nombre = "Administrador";
$email = "admin@agenda.com";
$password = "admin123"; 
$rol = "admin";

$pdo = getDBConnection();

//verificar si ya existe el admin
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email");
$stmt ->execute(['email' => $email]);
$adminExistente = $stmt->fetch(PDO::FETCH_ASSOC);

if($adminExistente) {
    die("El usuario administrador ya existe .\n");
}

//insertar el admin

$password_hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password_hash, rol) VALUES (:nombre, :email, :password_hash, :rol)");
$stmt->execute ([
    'nombre' => $nombre,
    'email' => $email,
    'password_hash' => $password_hash,
    'rol' => $rol,
]);

echo "Administrador creado correctamente .\n";
echo "Email: $email\nContraseña: $password\n";
