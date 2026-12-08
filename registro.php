<?php

const ARCHIVO_TRAMITES = __DIR__ . '/tramites.json';

/**
 *
 */
function leerTramites(): array
{
    if (!file_exists(ARCHIVO_TRAMITES)) {
        return [];
    }
    $datos = json_decode(file_get_contents(ARCHIVO_TRAMITES), true);
    return is_array($datos) ? $datos : [];
}

$errores = [];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ccomercio       = trim($_POST['ccomercio'] ?? '');
    $tipotra         = trim($_POST['tipotra'] ?? '');
    $naturalezaregi  = trim($_POST['naturalezaregi'] ?? '');
    $tipoPersona     = trim($_POST['tipoPersona'] ?? '');
    $organizacion    = trim($_POST['organizacion'] ?? 'No aplica');
    $nombre          = trim($_POST['nombre'] ?? '');
    $correo          = trim($_POST['correo'] ?? '');
    $tipoDocumento   = trim($_POST['tipoDocumento'] ?? '');
    $numeroDocumento = trim($_POST['numeroDocumento'] ?? '');
    $tieneNit        = trim($_POST['tieneNit'] ?? '');
    $estadoCivil     = trim($_POST['estadoCivil'] ?? 'No especificado');
    $genero          = trim($_POST['genero'] ?? '');

    
    if ($ccomercio === '' || $tipotra === '' || $naturalezaregi === '') {
        $errores[] = 'Debe seleccionar la cámara de comercio, el tipo de trámite y la naturaleza del registro.';
    }
    if ($tipoPersona === '') {
        $errores[] = 'Debe indicar la naturaleza jurídica del solicitante.';
    }
    if ($nombre === '' || strlen($nombre) < 3) {
        $errores[] = 'El nombre completo del solicitante es obligatorio (mínimo 3 caracteres).';
    }
    if ($correo === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'Debe ingresar un correo electrónico válido.';
    }
    if ($tipoDocumento === '' || $numeroDocumento === '') {
        $errores[] = 'Debe indicar el tipo y número de documento de identidad.';
    }
    if ($tieneNit === '' || $genero === '') {
        $errores[] = 'Complete los campos de NIT y género.';
    }

    
    if (empty($errores)) {
        $tramites = leerTramites();
        $tramites[] = [
            'radicado'        => 'CCC-' . date('Ymd') . '-' . (count($tramites) + 1),
            'fecha'           => date('d/m/Y H:i'),
            'ccomercio'       => $ccomercio,
            'tipotra'         => $tipotra,
            'naturalezaregi'  => $naturalezaregi,
            'tipoPersona'     => $tipoPersona,
            'organizacion'    => $organizacion !== '' ? $organizacion : 'No aplica',
            'nombre'          => $nombre,
            'correo'          => $correo,
            'documento'       => $tipoDocumento . ' ' . $numeroDocumento,
            'tieneNit'        => $tieneNit,
            'estadoCivil'     => $estadoCivil !== '' ? $estadoCivil : 'No especificado',
            'genero'          => $genero,
        ];

        file_put_contents(
            ARCHIVO_TRAMITES,
            json_encode($tramites, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX
        );

        
        header('Location: registro.php?guardado=1');
        exit;
    }
}

$tramitesGuardados = leerTramites();
$exito = isset($_GET['guardado']) && $_GET['guardado'] === '1';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Trámites | Cámara de Comercio de Casanare</title>

    <link rel="stylesheet" href="estilos.css">
    <link rel="stylesheet" href="responsive.css">
</head>

<body>

    <header>
        <h1>Cámara de Comercio de Casanare</h1>
        <p>Comprobante y Historial de Solicitudes Mercantiles</p>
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
            <h2>Gestión de Trámites Radicados</h2>

            <?php if ($exito): ?>
                <aside role="status">
                    <h3>Trámite radicado exitosamente</h3>
                    <p>La solicitud ha sido almacenada en el sistema de la Cámara de Comercio de Casanare.</p>
                </aside>
            <?php endif; ?>

            <?php if (!empty($errores)): ?>
                <div class="aviso-error" role="alert">
                    <p>No se pudo registrar el trámite por los siguientes motivos:</p>
                    <ul>
                        <?php foreach ($errores as $err): ?>
                            <li><?= htmlspecialchars($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="accesos-rapidos">
                <a href="empresas.html" class="btn-enlace">Registrar Nuevo Trámite</a>
                <a href="index.html" class="btn-enlace">Volver al Inicio</a>
            </div>

            <article>
                <h3>Historial de Solicitudes Almacenadas (<?= count($tramitesGuardados) ?>)</h3>

                <?php if (empty($tramitesGuardados)): ?>
                    <p>Aún no hay trámites registrados en el sistema.</p>
                <?php else: ?>
                    <table>
                        <caption>Trámites mercantiles registrados en el servidor</caption>
                        <thead>
                            <tr>
                                <th scope="col">Radicado</th>
                                <th scope="col">Fecha</th>
                                <th scope="col">Solicitante</th>
                                <th scope="col">Documento</th>
                                <th scope="col">Jurisdicción</th>
                                <th scope="col">Trámite</th>
                                <th scope="col">Naturaleza</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_reverse($tramitesGuardados) as $t): ?>
                                <tr>
                                    <th scope="row"><?= htmlspecialchars($t['radicado']) ?></th>
                                    <td><?= htmlspecialchars($t['fecha']) ?></td>
                                    <td><?= htmlspecialchars($t['nombre']) ?></td>
                                    <td><?= htmlspecialchars($t['documento']) ?></td>
                                    <td><?= htmlspecialchars($t['ccomercio']) ?></td>
                                    <td><?= htmlspecialchars($t['tipotra']) ?></td>
                                    <td><?= htmlspecialchars($t['tipoPersona']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </article>
        </section>
    </main>

    <footer>
        <h2>Estudiantes</h2>
        <p>
            Juan Camilo Baron Bohorquez<br>David Fernando Aldana Flores<br>Hayder steven acevedo
        </p>
    </footer>

</body>
</html>