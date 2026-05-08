<?php

namespace App\Modules\Auth;

use App\Core\View;

/**
 * Controlador de Autenticación
 */
class AuthController
{
    /**
     * Muestra la pantalla de Login
     */
    public function showLogin(): void
    {
        // Si ya está logueado, redirigir al dashboard
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_PATH . '/dashboard');
            exit;
        }
        View::render('auth/login');
    }

    /**
     * Procesa la petición de login (API)
     */
    public function login(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method Not Allowed']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $email = $input['email'] ?? '';
        $password = $input['password'] ?? '';

        if (empty($email) || empty($password)) {
            http_response_code(400);
            echo json_encode(['error' => 'Email y contraseña son requeridos']);
            return;
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        // Verificar usuario y contraseña (Argon2id por defecto si se creó con password_hash)
        if ($user && password_verify($password, $user['password_hash'])) {
            // Login exitoso, regenerar ID de sesión por seguridad (Previene Session Fixation)
            session_regenerate_id(true);
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];

            echo json_encode([
                'status' => 'success',
                'message' => 'Login exitoso',
                'redirect' => '/dashboard'
            ]);
        } else {
            // Fallo de autenticación
            http_response_code(401);
            echo json_encode(['error' => 'Credenciales inválidas']);
        }
    }

    /**
     * Cierra la sesión
     */
    public function logout(): void
    {
        session_unset();
        session_destroy();
        header('Location: ' . BASE_PATH . '/');
        exit;
    }
}
