<?php
declare(strict_types=1);

/*
 * Controlador de autenticación.
 * Se encarga de mostrar formularios y procesar login/registro.
 */

final class AuthController
{
    public function loginForm(?string $error = null): void
    {
        // $error se usa en la vista si viene informado
        require __DIR__ . '/../../public/views/login.php';
    }

    public function registroForm(?string $error = null): void
    {
        // $error se usa en la vista si viene informado
        require __DIR__ . '/../../public/views/registro.php';
    }

    public function loginSubmit(): void
    {
        try {
            $email = (string) ($_POST['email'] ?? '');
            $pass = (string) ($_POST['password'] ?? '');

            (new UsuarioService())->login($email, $pass);

            Helpers::redirect('catalogo');
        } catch (Throwable $e) {
            $this->loginForm($e->getMessage());
        }
    }

    public function registroSubmit(): void
    {
        try {
            $nombre = (string) ($_POST['nombre'] ?? '');
            $email = (string) ($_POST['email'] ?? '');
            $pass = (string) ($_POST['password'] ?? '');

            (new UsuarioService())->registro($nombre, $email, $pass);

            Helpers::redirect('catalogo');
        } catch (Throwable $e) {
            $this->registroForm($e->getMessage());
        }
    }

    public function logout(): void
    {
        Auth::logout();
        Helpers::redirect('home');
    }
}
