<?php
require_once 'sesion.php';
require_once 'usuarios.php';

exigirSesion();
$user = usuarioActual();
$listaUsuarios = leerUsuarios();
$horaInicio = isset($_SESSION['desde']) ? date('d/m/Y H:i:s', $_SESSION['desde']) : 'Reciente';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Panel | Cámara de Comercio de Casanare</title>

    <link rel="stylesheet" href="estilos.css">
    <link rel="stylesheet" href="responsive.css">
</head>

<body>

    <header>
        <h1>Cámara de Comercio de Casanare</h1>
        <p>Panel de Gestión Empresarial y Registro Mercantil</p>
    </header>

    <nav aria-label="Menú principal">
        <ul>
            <li><a href="index.html">Inicio</a></li>
            <li><a href="index.html#servicios">Servicios</a></li>
            <li><a href="index.html#estadisticas">Estadísticas</a></li>
            <li><a href="empresas.html">Empresas</a></li>
            <li><a href="contacto.html">Contacto</a></li>
            <li><a href="panel.php">Mi Panel</a></li>
            <li><a href="logout.php">Salir (<?= htmlspecialchars($user['usuario']) ?>)</a></li>
        </ul>
    </nav>

    <main>
        <section>
            <h2>Bienvenido(a), <?= htmlspecialchars($user['nombre']) ?></h2>

            <article>
                <h3>Resumen de la sesión actual</h3>
                <ul>
                    <li><strong>Usuario conectado:</strong> <?= htmlspecialchars($user['usuario']) ?></li>
                    <li><strong>Rol en el sistema:</strong> <?= htmlspecialchars($user['rol']) ?></li>
                    <li><strong>Inicio de sesión:</strong> <?= htmlspecialchars($horaInicio) ?></li>
                </ul>
            </article>

            <article>
                <h3>Accesos rápidos</h3>
                <p>Seleccione la gestión que desea realizar en el portal:</p>
                <div class="accesos-rapidos">
                    <a href="empresas.html" class="btn-enlace">Registrar Trámite Mercantil</a>
                    <a href="index.html#registro-negocios" class="btn-enlace">Añadir Nuevo Comercio</a>
                    <a href="index.html#estadisticas" class="btn-enlace">Calculadora de Ingresos</a>
                </div>
            </article>

            <?php if ($user['rol'] === 'administrador'): ?>
            <article>
                <h3>Usuarios habilitados en el sistema</h3>
                <table border="1">
                    <thead>
                        <tr>
                            <th scope="col">Usuario</th>
                            <th scope="col">Nombre Completo</th>
                            <th scope="col">Rol Asignado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($listaUsuarios as $u): ?>
                        <tr>
                            <td><?= htmlspecialchars($u['usuario']) ?></td>
                            <td><?= htmlspecialchars($u['nombre']) ?></td>
                            <td><?= htmlspecialchars($u['rol']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </article>
            <?php endif; ?>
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