<?php
/* edroh :) */

/* 
   Panel principal del sistema.
   Desde aquí se muestran las opciones según el rol del usuario.
*/

session_start();

/* 
   Si no hay sesión iniciada, se devuelve al login.
   Esto evita entrar al panel escribiendo la URL directo.
*/
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Control Grúa</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>

<!-- Barra superior con usuario conectado y cierre de sesión -->
<header class="topbar">
    <h1>Control Grúa</h1>
    <div>
        <span><?= htmlspecialchars($_SESSION['nombre']) ?> | <?= htmlspecialchars($_SESSION['rol']) ?></span>
        <a href="logout.php">Cerrar sesión</a>
    </div>
</header>

<!-- Contenido principal del panel -->
<main class="contenedor">
    <h2>Panel principal</h2>
    <p>Bienvenido al sistema web Control Grúa.</p>

    <!-- Tarjetas de acceso según el perfil del usuario -->
    <div class="cards">

        <!-- Opciones que se muestran solo para Operador -->
        <?php if ($_SESSION['rol'] === 'Operador'): ?>
            <a class="card" href="operador/checklist.php">Registrar Checklist</a>
            <a class="card" href="operador/falla.php">Reportar Falla</a>
        <?php endif; ?>

        <!-- Opciones que se muestran solo para Supervisor -->
        <?php if ($_SESSION['rol'] === 'Supervisor'): ?>
            <a class="card" href="supervisor/gruas.php">Gestión de Grúas</a>
            <a class="card" href="supervisor/mantenciones.php">Mantenciones</a>
            <a class="card" href="supervisor/reportes.php">Reportes</a>
            <a class="card" href="supervisor/usuarios.php">Usuarios</a>
        <?php endif; ?>

    </div>
</main>

</body>
</html>