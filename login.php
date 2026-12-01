<?php
require_once 'sesion.php';
require_once 'usuarios.php';

iniciarSesion();

if (haySesion()) {
    header('Location: panel.php');
    exit;
}

$error   = '';
$usuario = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $clave   = $_POST['clave'] ?? '';

    if ($usuario === '' || $clave === '') {
        $error = 'Escriba el usuario y la contraseña.';
    } else {
        $u = verificarCredenciales($usuario, $clave);

        if ($u === null) {
            $error = 'Usuario o contraseña incorrectos.';
            usleep(400000);
        } else {
            abrirSesionDe($u);
            header('Location: panel.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Administrativo | Cámara de Comercio de Casanare</title>

    <link rel="stylesheet" href="estilos.css">
    <link rel="stylesheet" href="responsive.css">
</head>

<body>

    <header>
        <h1>Cámara de Comercio de Casanare</h1>
        <p>
            Organización que apoya el desarrollo empresarial y comercial del departamento de Casanare.
        </p>
    </header>

    <nav aria-label="Menú principal">
        <ul>
            <li><a href="index.html">Inicio</a></li>
            <li><a href="index.html#servicios">Servicios</a></li>
            <li><a href="index.html#estadisticas">Estadísticas</a></li>
            <li><a href="empresas.html">Empresas</a></li>
            <li><a href="contacto.html">Contacto</a></li>
            <li><a href="login.php">Acceso</a></li>
        </ul>
    </nav>

    <main>
        <section>
            <h2>Acceso al Panel Administrativo</h2>

            <?php if ($error !== ''): ?>
                <p class="aviso-error" role="alert"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="POST" action="">
                <fieldset>
                    <legend>Credenciales de ingreso</legend>

                    <div class="form-group">
                        <label for="usuario">Usuario</label>
                        <input type="text" id="usuario" name="usuario" required
                               autocomplete="username"
                               placeholder="Ej. admin"
                               value="<?= htmlspecialchars($usuario) ?>">
                    </div>

                    <div class="form-group">
                        <label for="clave">Contraseña</label>
                        <input type="password" id="clave" name="clave" required
                               autocomplete="current-password"
                               placeholder="Ingrese su contraseña">
                    </div>
                </fieldset>

                <button type="submit">Entrar al sistema</button>

                <aside class="caja-credenciales">
                    <strong>Credenciales de prueba (Proyecto Académico):</strong><br>
                    Usuario: <code>admin</code> / Contraseña: <code>casanare2026</code><br>
                    Usuario: <code>asesor</code> / Contraseña: <code>yopal123</code>
                </aside>
            </form>
        </section>
    </main>

    <footer>
        <h1>Estudiantes</h1>
        <p>
            Juan Camilo Baron Bohorquez<br>David Fernando Aldana Flores<br>Hayder steven acevedo
        </p>
    </footer>

</body>
</html>