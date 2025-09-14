<?php 

require_once __DIR__ . '/../models/Usuario.php';

class AuthController {
    //mostrar formulario login
    public function login() {
        require __DIR__ . '/../views/auth/login.php';
    }
    //Procesar login
    public function loginPost() {
        

        if($_SERVER['REQUEST_METHOD'] ==='POST'){
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $usuarioModel = new Usuario();
            $user = $usuarioModel->verifyPassword($email, $password);
           // var_dump($user);
            //exit;

        if ($user) {
            $_SESSION['usuario'] = [
                'id' => $user['id'],
                'nombre' => $user['nombre'],
                'rol' => $user['rol']
            ];
            header('Location: index.php');
            exit;
        } else{
            $error = "Email o contraseña incorrectos";
            require __DIR__ . '/../views/auth/login.php';
        }
        }
    }

    //mostrar formulario registro
    public function register(){
        require __DIR__ . '/../views/auth/register.php';
    }

    //procesar registro
    public function registerPost() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $_POST['nombre'] ?? ''; 
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $rol = $_POST['rol'] ?? 'estudiante';

            $usuarioModel = new Usuario();
            if ($usuarioModel->findByEmail($email)) { 
                $error = "El email ya está registrado";
                require __DIR__ . '/../views/auth/register.php';
                return;
            }

            $usuarioModel ->create ($nombre, $email, $password, $rol);
            $success = "Registro exitoso. Ahora puedes iniciar sesión.";
            require __DIR__ . '/../views/auth/login.php';
        }
    }

    //logout
    public function logout() {
        session_destroy();
        header('Location: index.php?controller=auth&action=login');
        exit;
    }

}
