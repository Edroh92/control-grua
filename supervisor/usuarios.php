<?php
/* edroh :) */

/* 
   Módulo para gestionar usuarios.
   Este módulo lo usa el supervisor para crear usuarios
   y asignarles un perfil dentro del sistema.
*/

require_once '../includes/auth.php';
soloSupervisor();
require_once '../config/db.php';

/* Variables para mostrar mensajes al usuario */
$mensaje = '';
$tipoMensaje = 'alerta-ok';

/* Se cargan los roles disponibles, como Operador y Supervisor */
$roles = $pdo->query("
    SELECT id_rol, nombre_rol 
    FROM roles 
    ORDER BY nombre_rol
")->fetchAll(PDO::FETCH_ASSOC);

/* Si el formulario fue enviado, se procesan los datos */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $usuario = trim($_POST['usuario'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $clave = trim($_POST['clave'] ?? '');
    $id_rol = $_POST['id_rol'] ?? '';
    $estado = $_POST['estado'] ?? 'Activo';

    /* Se revisa que los campos obligatorios estén completos */
    if (!empty($nombre) && !empty($usuario) && !empty($correo) && !empty($clave) && !empty($id_rol)) {
        try {
            /* Se encripta la contraseña antes de guardarla */
            $password_hash = password_hash($clave, PASSWORD_DEFAULT);

            /* Se prepara el registro del nuevo usuario */
            $stmt = $pdo->prepare("
                INSERT INTO usuarios 
                (id_rol, nombre, usuario, correo, password_hash, estado)
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            /* Se guarda el usuario en la base de datos */
            $stmt->execute([
                $id_rol,
                $nombre,
                $usuario,
                $correo,
                $password_hash,
                $estado
            ]);

            $mensaje = 'Usuario registrado correctamente.';
            $tipoMensaje = 'alerta-ok';

        } catch (Exception $e) {
            /* Este mensaje puede aparecer si el usuario o correo ya existe */
            $mensaje = 'Error al registrar el usuario. El nombre de usuario o correo ya existe.';
            $tipoMensaje = 'alerta-error';
        }
    } else {
        $mensaje = 'Debe completar todos los campos obligatorios.';
        $tipoMensaje = 'alerta-error';
    }
}

/* 
   Se obtiene el listado de usuarios registrados.
   Se une con roles para mostrar el nombre del perfil asignado.
*/
$usuarios = $pdo->query("
    SELECT 
        u.id_usuario,
        u.nombre,
        u.usuario,
        u.correo,
        u.estado,
        r.nombre_rol
    FROM usuarios u
    INNER JOIN roles r ON u.id_rol = r.id_rol
    ORDER BY u.id_usuario DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios - Control Grúa</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>

<!-- Barra superior con usuario conectado y cierre de sesión -->
<header class="topbar">
    <h1>Control Grúa</h1>
    <div>
        <span><?= htmlspecialchars($_SESSION['nombre']) ?> | <?= htmlspecialchars($_SESSION['rol']) ?></span>
        <a href="../logout.php">Cerrar sesión</a>
    </div>
</header>

<!-- Contenido principal del módulo -->
<main class="contenedor">
    <h2>Gestión de Usuarios</h2>
    <p>Módulo para registrar usuarios del sistema y asignar perfiles de Operador o Supervisor.</p>

    <a href="../dashboard.php" class="volver">Volver al panel</a>

    <!-- Mensaje que aparece al guardar o cuando ocurre un error -->
    <?php if ($mensaje): ?>
        <div class="<?= $tipoMensaje ?>"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <!-- Formulario para crear un nuevo usuario -->
    <form method="POST" class="formulario">
        <label>Nombre completo</label>
        <input 
            type="text" 
            name="nombre" 
            required 
            placeholder="Ejemplo: Juan Pérez"
        >

        <label>Usuario</label>
        <input 
            type="text" 
            name="usuario" 
            required 
            placeholder="Ejemplo: jperez"
        >

        <label>Correo</label>
        <input 
            type="email" 
            name="correo" 
            required 
            placeholder="Ejemplo: jperez@controlgrua.cl"
        >

        <label>Contraseña</label>
        <input 
            type="password" 
            name="clave" 
            required 
            placeholder="Ingrese contraseña"
        >

        <label>Rol</label>
        <select name="id_rol" required>
            <option value="">Seleccione rol</option>
            <?php foreach ($roles as $rol): ?>
                <option value="<?= $rol['id_rol'] ?>">
                    <?= htmlspecialchars($rol['nombre_rol']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Estado</label>
        <select name="estado" required>
            <option value="Activo">Activo</option>
            <option value="Inactivo">Inactivo</option>
        </select>

        <button type="submit">Guardar Usuario</button>
    </form>

    <h3>Listado de usuarios registrados</h3>

    <!-- Tabla con los usuarios creados en el sistema -->
    <div class="tabla-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Usuario</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><?= htmlspecialchars($u['id_usuario']) ?></td>
                        <td><?= htmlspecialchars($u['nombre']) ?></td>
                        <td><?= htmlspecialchars($u['usuario']) ?></td>
                        <td><?= htmlspecialchars($u['correo']) ?></td>
                        <td><?= htmlspecialchars($u['nombre_rol']) ?></td>
                        <td><?= htmlspecialchars($u['estado']) ?></td>
                    </tr>
                <?php endforeach; ?>

                <!-- Mensaje si todavía no hay usuarios registrados -->
                <?php if (count($usuarios) === 0): ?>
                    <tr>
                        <td colspan="6">No existen usuarios registrados.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<!-- Archivo de validaciones del formulario -->
<script src="../assets/js/validaciones.js"></script>
</body>
</html>