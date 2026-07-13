<?php
/* edroh :) */

/* 
   Módulo para reportar fallas o eventos de seguridad.
   Este formulario lo utiliza el operador cuando detecta algún problema en una grúa.
*/

require_once '../includes/auth.php';
soloOperador();
require_once '../config/db.php';

/* Variable para mostrar mensajes al usuario */
$mensaje = '';

/* Se cargan las grúas disponibles para seleccionarlas en el formulario */
$gruas = $pdo->query("
    SELECT id_grua, numero_interno, modelo 
    FROM gruas 
    ORDER BY numero_interno
")->fetchAll(PDO::FETCH_ASSOC);

/* Si el formulario fue enviado, se procesan los datos */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_grua = $_POST['id_grua'] ?? '';
    $tipo_evento = $_POST['tipo_evento'] ?? '';
    $prioridad = $_POST['prioridad'] ?? '';
    $descripcion = trim($_POST['descripcion'] ?? '');

    /* Se revisa que los campos obligatorios estén completos */
    if (!empty($id_grua) && !empty($tipo_evento) && !empty($prioridad) && !empty($descripcion)) {
        try {
            /* Se prepara el registro de la falla o evento */
            $stmt = $pdo->prepare("
                INSERT INTO fallas 
                (id_grua, id_usuario_reporta, tipo_evento, prioridad, descripcion)
                VALUES (?, ?, ?, ?, ?)
            ");

            /* Se guarda la información ingresada por el operador */
            $stmt->execute([
                $id_grua,
                $_SESSION['id_usuario'],
                $tipo_evento,
                $prioridad,
                $descripcion
            ]);

            $mensaje = 'Falla o evento registrado correctamente.';

        } catch (Exception $e) {
            /* Si ocurre un error, se muestra un mensaje simple */
            $mensaje = 'Error al registrar la falla o evento.';
        }
    } else {
        $mensaje = 'Debe completar todos los campos obligatorios.';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Falla - Control Grúa</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>

<!-- Barra superior con usuario conectado y opción de cerrar sesión -->
<header class="topbar">
    <h1>Control Grúa</h1>
    <div>
        <span><?= htmlspecialchars($_SESSION['nombre']) ?> | <?= htmlspecialchars($_SESSION['rol']) ?></span>
        <a href="../logout.php">Cerrar sesión</a>
    </div>
</header>

<!-- Contenido principal del módulo -->
<main class="contenedor">
    <h2>Reporte de Falla o Evento de Seguridad</h2>
    <p>Formulario para registrar fallas mecánicas, daños o eventos de seguridad asociados a una grúa.</p>

    <a href="../dashboard.php" class="volver">Volver al panel</a>

    <!-- Mensaje que aparece después de guardar o si falta algún dato -->
    <?php if ($mensaje): ?>
        <div class="alerta-ok"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <!-- Formulario para reportar la falla o evento -->
    <form method="POST" class="formulario">
        <label>Grúa</label>
        <select name="id_grua" required>
            <option value="">Seleccione una grúa</option>
            <?php foreach ($gruas as $g): ?>
                <option value="<?= $g['id_grua'] ?>">
                    <?= htmlspecialchars($g['numero_interno'] . ' - ' . $g['modelo']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Tipo de evento</label>
        <select name="tipo_evento" required>
            <option value="">Seleccione tipo de evento</option>
            <option value="Falla mecánica">Falla mecánica</option>
            <option value="Daño">Daño</option>
            <option value="Evento de seguridad">Evento de seguridad</option>
            <option value="Otro">Otro</option>
        </select>

        <label>Prioridad</label>
        <select name="prioridad" required>
            <option value="">Seleccione prioridad</option>
            <option value="Baja">Baja</option>
            <option value="Media">Media</option>
            <option value="Alta">Alta</option>
            <option value="Crítica">Crítica</option>
        </select>

        <label>Descripción de la falla o evento</label>
        <textarea 
            name="descripcion" 
            required 
            placeholder="Ejemplo: La grúa presenta fuga de aceite en el lateral de la horquilla."
        ></textarea>

        <button type="submit">Guardar Reporte</button>
    </form>
</main>

<!-- Archivo de validaciones del formulario -->
<script src="../assets/js/validaciones.js"></script>
</body>
</html>