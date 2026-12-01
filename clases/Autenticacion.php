<?php
class Autenticacion
{
    /**
     * Intenta iniciar sesión. Devuelve el nivel ('admin' | 'usuario') o null si falla.
     */
    public static function log_in(string $email, string $password): ?string
    {
        $usuario = Usuario::get_x_email($email);

        if (!$usuario || !password_verify($password, $usuario->getClave())) {
            Alerta::add_alerta('danger', 'El email o la contraseña no son correctos.');
            return null;
        }

        session_regenerate_id(true);
        $_SESSION['loggedIn'] = [
            'id'       => $usuario->getId(),
            'nombre'   => $usuario->getNombre(),
            'apellido' => $usuario->getApellido(),
            'email'    => $usuario->getEmail(),
            'id_nivel' => $usuario->getIdNivel(),
            'nivel'    => $usuario->getNivel(),
        ];

        return $usuario->getNivel();
    }

    public static function log_out(): void
    {
        unset($_SESSION['loggedIn']);
        session_regenerate_id(true);
    }

    public static function logueado(): bool
    {
        return isset($_SESSION['loggedIn']);
    }

    public static function es_admin(): bool
    {
        return self::logueado() && $_SESSION['loggedIn']['nivel'] === 'admin';
    }

    /**
     * Corta la ejecución y redirige si no es admin.
     * $redirect es relativo al archivo que lo llama.
     */
    public static function verify_admin(string $redirect = 'index.php?p=login'): void
    {
        if (!self::es_admin()) {
            Alerta::add_alerta('warning', 'Debés iniciar sesión como administrador para continuar.');
            header("Location: $redirect");
            exit;
        }
    }

    /**
     * Para páginas públicas que exijan estar logueado (cualquier nivel).
     */
    public static function verify(string $redirect = 'index.php?p=login'): void
    {
        if (!self::logueado()) {
            Alerta::add_alerta('warning', 'Debés iniciar sesión para continuar.');
            header("Location: $redirect");
            exit;
        }
    }
}