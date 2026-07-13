<?php
/* edroh :) */

/* 
   Pantalla de inicio de sesión.
   Aquí el usuario ingresa con su usuario y contraseña para entrar al sistema.
*/

session_start();
require_once 'config/db.php';

/* Variable para mostrar mensaje si el login falla */
$error = '';

/* Si el formulario fue enviado, se revisan los datos ingresados */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario']);
    $clave = trim($_POST['clave']);

    /* 
       Se busca el usuario en la base de datos.
       Solo se consideran usuarios que estén activos.
    */
    $stmt = $pdo->prepare("
        SELECT u.*, r.nombre_rol 
        FROM usuarios u
        INNER JOIN roles r ON u.id_rol = r.id_rol
        WHERE u.usuario = ? AND u.estado = 'Activo'
    ");
    $stmt->execute([$usuario]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    /* 
       Si el usuario existe y la contraseña es correcta,
       se guardan los datos principales en la sesión.
    */
    if ($user && password_verify($clave, $user['password_hash'])) {
        $_SESSION['id_usuario'] = $user['id_usuario'];
        $_SESSION['nombre'] = $user['nombre'];
        $_SESSION['rol'] = $user['nombre_rol'];

        /* Se registra el acceso exitoso del usuario */
        $ip = $_SERVER['REMOTE_ADDR'];
        $log = $pdo->prepare("
            INSERT INTO historial_accesos (id_usuario, resultado, ip_origen)
            VALUES (?, 'Exitoso', ?)
        ");
        $log->execute([$user['id_usuario'], $ip]);

        /* Si todo está correcto, se envía al panel principal */
        header("Location: dashboard.php");
        exit;
    } else {
        /* Mensaje cuando el usuario o la contraseña no coinciden */
        $error = 'Usuario o contraseña incorrectos.';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Control Grúa - Login</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body class="login-body">

<!-- Caja principal del login -->
<div class="login-container">
    <h1>Control Grúa</h1>
    <p>Sistema web de control de grúas</p>

    <!-- Mensaje de error si el login no es correcto -->
    <?php if ($error): ?>
        <div class="alerta-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Formulario de ingreso al sistema -->
    <form method="POST">
        <label>Usuario</label>
        <input type="text" name="usuario" required>

        <label>Contraseña</label>
        <input type="password" name="clave" required>

        <button type="submit">Ingresar</button>

        <!-- Mensaje informativo para recuperación de contraseña -->
        <p class="recuperar-clave">
            ¿Olvidaste tu contraseña? Solicita el reinicio al supervisor del sistema.
        </p>
    </form>

    <!-- Usuarios de prueba para la revisión del sistema -->
    <div class="datos-prueba">
        <p><strong>Operador:</strong> operador / 123456</p>
        <p><strong>Supervisor:</strong> supervisor / 123456</p>
    </div>
</div>

<script src="assets/js/validaciones.js"></script>
</body>
</html>