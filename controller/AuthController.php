<?php
class AuthController {
    private $usuarioModel;
    
    public function __construct() {
        $this->usuarioModel = new Usuario();
    }
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            if (empty($email) || empty($password)) {
                $_SESSION['error'] = 'Por favor, complete todos los campos';
                $this->renderLogin();
                return;
            }
            
            $usuario = $this->usuarioModel->findByEmail($email);
            
            if ($usuario && $this->usuarioModel->verifyPassword($password, $usuario['clave'])) {
                $_SESSION['user_id'] = $usuario['id'];
                $_SESSION['user_name'] = $usuario['nombre'];
                $_SESSION['user_email'] = $usuario['email'];
                $_SESSION['role'] = $usuario['role'];
                
                // Redireccionar según el rol
                if ($usuario['role'] === 'administrador') {
                    header('Location: index.php?controller=admin');
                } else {
                    header('Location: index.php?controller=cliente');
                }
                exit;
            } else {
                $_SESSION['error'] = 'Credenciales incorrectas';
            }
        }
        
        $this->renderLogin();
    }
    
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'] ?? '',
                'email' => $_POST['email'] ?? '',
                'clave' => $_POST['password'] ?? '',
                'direccion' => $_POST['direccion'] ?? '',
                'telefono' => $_POST['telefono'] ?? '',
                'role' => 'cliente'
            ];
            
            // Validaciones básicas
            if (empty($data['nombre']) || empty($data['email']) || empty($data['clave'])) {
                $_SESSION['error'] = 'Por favor, complete todos los campos obligatorios';
                $this->renderRegister();
                return;
            }
            
            // Verificar si el email ya existe
            if ($this->usuarioModel->findByEmail($data['email'])) {
                $_SESSION['error'] = 'El email ya está registrado';
                $this->renderRegister();
                return;
            }
            
            if ($this->usuarioModel->create($data)) {
                $_SESSION['success'] = 'Usuario registrado exitosamente. Puede iniciar sesión.';
                header('Location: index.php?controller=auth&action=login');
                exit;
            } else {
                $_SESSION['error'] = 'Error al registrar el usuario';
            }
        }
        
        $this->renderRegister();
    }
    
    public function logout() {
        session_destroy();
        header('Location: index.php');
        exit;
    }
    
    private function renderLogin() {
        $error = $_SESSION['error'] ?? '';
        $success = $_SESSION['success'] ?? '';
        unset($_SESSION['error'], $_SESSION['success']);
        
        include VIEW_PATH . '/login/login.php';
    }
    
    private function renderRegister() {
        $error = $_SESSION['error'] ?? '';
        $success = $_SESSION['success'] ?? '';
        unset($_SESSION['error'], $_SESSION['success']);
        
        include VIEW_PATH . '/login/register.php';
    }
}
?>
