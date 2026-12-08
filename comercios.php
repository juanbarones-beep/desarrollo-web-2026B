<?php
session_start();
require_once __DIR__ . '/conexion.php';

// Proteger el panel igual que login.php
if (empty($_SESSION['usuario']) && empty($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$errores = [];
$comercioEditar = null;

// 1. PROCESAR CREAR, ACTUALIZAR O ELIMINAR POR POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'crear') {
        $nombre    = trim($_POST['nombre'] ?? '');
        $municipio = trim($_POST['municipio'] ?? '');
        $sector    = trim($_POST['sector'] ?? '');

        if ($nombre === '' || $municipio === '' || $sector === '') {
            $errores[] = 'Todos los campos son obligatorios para registrar el comercio.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO comercios (nombre, municipio, sector) VALUES (?, ?, ?)");
            $stmt->execute([$nombre, $municipio, $sector]);
            header('Location: comercios.php?msg=creado');
            exit;
        }
    }

    if ($accion === 'actualizar') {
        $id        = (int)($_POST['id'] ?? 0);
        $nombre    = trim($_POST['nombre'] ?? '');
        $municipio = trim($_POST['municipio'] ?? '');
        $sector    = trim($_POST['sector'] ?? '');
        $estado    = trim($_POST['estado'] ?? 'Activo / Formalizado');

        if ($id <= 0 || $nombre === '' || $municipio === '' || $sector === '') {
            $errores[] = 'Datos inválidos para actualizar el comercio.';
        } else {
            $stmt = $pdo->prepare("UPDATE comercios SET nombre = ?, municipio = ?, sector = ?, estado = ? WHERE id = ?");
            $stmt->execute([$nombre, $municipio, $sector, $estado, $id]);
            header('Location: comercios.php?msg=actualizado');
            exit;
        }
    }

    if ($accion === 'eliminar') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("DELETE FROM comercios WHERE id = ?");
            $stmt->execute([$id]);
            header('Location: comercios.php?msg=eliminado');
            exit;
        }
    }
}

// 2. CARGAR DATOS SI SE PULSÓ "EDITAR"
if (isset($_GET['editar'])) {
    $idEditar = (int)$_GET['editar'];
    $stmt = $pdo->prepare("SELECT * FROM comercios WHERE id = ?");
    $stmt->execute([$idEditar]);
    $comercioEditar = $stmt->fetch();
}

$mensaje = $_GET['msg'] ?? '';
$horaCarga = date('H:i:s');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Directorio en Vivo (JSON + Fetch) | Cámara de Comercio de Casanare</title>
    <link rel="stylesheet" href="estilos.css">
    <link rel="stylesheet" href="responsive.css">
</head>

<body>

    <header>
        <h1>Cámara de Comercio de Casanare</h1>
        <p>Directorio Oficial de Comercios — Consulta Asíncrona con JSON y Fetch</p>
    </header>

    <nav aria-label="Menú principal">
        <ul>
            <li><a href="index.html">Inicio</a></li>
            <li><a href="comercios.php">Directorio (BD)</a></li>
            <li><a href="empresas.html">Empresas</a></li>
            <li><a href="contacto.html">Contacto</a></li>
            <li><a href="panel.php">Mi Panel</a></li>
        </ul>
    </nav>

    <main>
        <section>
            <h2><?= $comercioEditar ? 'Editar Comercio Registrado' : 'Registro de Comercios en Base de Datos' ?></h2>

            <?php if ($mensaje === 'creado'): ?>
                <aside role="status"><p>Comercio guardado correctamente en MariaDB.</p></aside>
            <?php elseif ($mensaje === 'actualizado'): ?>
                <aside role="status"><p>Registro actualizado correctamente en MariaDB.</p></aside>
            <?php elseif ($mensaje === 'eliminado'): ?>
                <aside role="status"><p>Comercio eliminado definitivamente de la base de datos.</p></aside>
            <?php endif; ?>

            <?php if (!empty($errores)): ?>
                <div class="aviso-error" role="alert">
                    <?php foreach ($errores as $e): ?>
                        <p><?= htmlspecialchars($e) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="comercios.php" method="post">
                <fieldset>
                    <legend><?= $comercioEditar ? 'Modificar datos del comercio #' . (int)$comercioEditar['id'] : 'Añadir nuevo comercio a MariaDB' ?></legend>

                    <input type="hidden" name="accion" value="<?= $comercioEditar ? 'actualizar' : 'crear' ?>">
                    <?php if ($comercioEditar): ?>
                        <input type="hidden" name="id" value="<?= (int)$comercioEditar['id'] ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="nombre">Nombre del Comercio</label>
                        <input type="text" id="nombre" name="nombre" required
                               value="<?= htmlspecialchars($comercioEditar['nombre'] ?? '') ?>"
                               placeholder="Ej. Ferretería El Llano">
                    </div>

                    <div class="form-group">
                        <label for="municipio">Municipio (sugerencias cargadas desde municipios.json)</label>
                        <input type="text" id="municipio" name="municipio" list="lista-municipios" required
                               value="<?= htmlspecialchars($comercioEditar['municipio'] ?? '') ?>"
                               placeholder="Escribe o selecciona un municipio de Casanare">
                        <datalist id="lista-municipios"></datalist>
                    </div>

                    <div class="form-group">
                        <label for="sector">Sector Predominante</label>
                        <select id="sector" name="sector" required>
                            <option value="">Seleccione el sector</option>
                            <?php
                            $sectores = ['Comercio al por menor', 'Servicios', 'Agroindustria', 'Turismo y Gastronomía'];
                            $secActual = $comercioEditar['sector'] ?? '';
                            foreach ($sectores as $s):
                            ?>
                                <option value="<?= $s ?>" <?= $secActual === $s ? 'selected' : '' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <?php if ($comercioEditar): ?>
                        <div class="form-group">
                            <label for="estado">Estado del Registro</label>
                            <select id="estado" name="estado" required>
                                <option value="Activo / Formalizado" <?= ($comercioEditar['estado'] ?? '') === 'Activo / Formalizado' ? 'selected' : '' ?>>Activo / Formalizado</option>
                                <option value="En renovación" <?= ($comercioEditar['estado'] ?? '') === 'En renovación' ? 'selected' : '' ?>>En renovación</option>
                                <option value="Inactivo" <?= ($comercioEditar['estado'] ?? '') === 'Inactivo' ? 'selected' : '' ?>>Inactivo</option>
                            </select>
                        </div>
                    <?php endif; ?>
                </fieldset>

                <button type="submit"><?= $comercioEditar ? 'Guardar Cambios' : 'Registrar Comercio' ?></button>
                <?php if ($comercioEditar): ?>
                    <a href="comercios.php" class="btn-enlace">Cancelar Edición</a>
                <?php endif; ?>
            </form>

            <article>
                <h3>Directorio de Comercios en Vivo (Sin recargar)</h3>

                <!-- BUSCADOR CON ANTIRREBOTE DE 300ms -->
                <div class="form-group">
                    <label for="buscarComercio">Filtrar por nombre, municipio o sector:</label>
                    <input type="text" id="buscarComercio" placeholder="Escribe para buscar en tiempo real (ej. Yopal, Servicios)...">
                </div>

                <!-- CONTENEDOR DE ERRORES DE FETCH (404 / 401) -->
                <div id="errorApi" class="aviso-error" role="alert" style="display: none;"></div>

                <table>
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nombre del Comercio</th>
                            <th scope="col">Municipio</th>
                            <th scope="col">Sector</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <!-- TBODY VACÍO: Se llena dinámicamente vía Fetch + textContent -->
                    <tbody id="cuerpoTablaComercios"></tbody>
                </table>

                <p id="resumenTotal" class="mensaje-principal">Cargando registros desde MariaDB...</p>
            </article>
        </section>
    </main>

    <footer>
        <h2>Estudiantes</h2>
        <p>
            Juan Camilo Baron Bohorquez<br>David Fernando Aldana Flores<br>Hayder steven acevedo
        </p>
        <p><strong>Página cargada a las: <?= $horaCarga ?></strong> (esta hora no cambia al filtrar)</p>
    </footer>

    <script src="js/comercios-vivo.js"></script>
</body>
</html>