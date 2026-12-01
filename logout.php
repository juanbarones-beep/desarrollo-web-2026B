<?php
require_once 'sesion.php';
cerrarSesion();
header('Location: login.php');
exit;