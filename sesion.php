<?php
function iniciarSesion(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => false,
        'path'     => '/',
    ]);

    session_start();
}

function abrirSesionDe(array $usuario): void
{
    iniciarSesion();
    session_regenerate_id(true);

    $_SESSION['usuario'] = $usuario['usuario'];
    $_SESSION['nombre']  = $usuario['nombre'];
    $_SESSION['rol']     = $usuario['rol'];
    $_SESSION['desde']   = time();
}

function haySesion(): bool
{
    iniciarSesion();
    return isset($_SESSION['usuario']);
}

function usuarioActual(): ?array
{
    if (!haySesion()) {
        return null;
    }
    return [
        'usuario' => $_SESSION['usuario'],
        'nombre'  => $_SESSION['nombre'],
        'rol'     => $_SESSION['rol'],
    ];
}

function exigirSesion(): void
{
    if (!haySesion()) {
        header('Location: login.php');
        exit;
    }
}

function cerrarSesion(): void
{
    iniciarSesion();
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $p['path'],
            $p['domain'],
            $p['secure'],
            $p['httponly']
        );
    }

    session_destroy();
}