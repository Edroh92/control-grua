<?php
/* edroh :) */

/* 
   Módulo para registrar el checklist diario de la grúa.
   Este formulario lo usa solamente el operador.
*/

require_once '../includes/auth.php';
soloOperador();
require_once '../config/db.php';

/* Variable para mostrar mensajes al usuario */
$mensaje = '';

/* Se cargan las grúas disponibles para mostrarlas en el formulario */
$gruas = $pdo->query("
    SELECT id_grua, numero_interno, modelo 
    FROM gruas 
    ORDER BY numero_interno
")->fetchAll(PDO::FETCH_ASSOC);

/* Se cargan los turnos registrados en el sistema */
$turnos = $pdo->query("
    SELECT id_turno, nombre_turno 
    FROM turnos
")->fetchAll(PDO::FETCH_ASSOC);

/* Se cargan los puntos activos que tendrá el checklist */
$items = $pdo->query("
    SELECT id_item, seccion, descripcion 
    FROM items_checklist 
    WHERE activo = 1
")->fetchAll(PDO::FETCH_ASSOC);

/* Si el formulario fue enviado, se procesan los datos */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_grua = $_POST['id_grua'] ?? '';
    $id_turno = $_POST['id_turno'] ?? '';
    $horometro = $_POST['horometro'] ?? '';
    $estado_final = $_POST['estado_final'] ?? '';
    $observacion_general = trim($_POST['observacion_general'] ?? '');

    /* Se revisa que los datos principales no estén vacíos */
    if (!empty($id_grua) && !empty($id_turno) && !empty($horometro) && !empty($estado_final)) {
        try {
            /* Se inicia una transacción para guardar todo de forma segura */
            $pdo->beginTransaction();

            /* Se guarda el encabezado del checklist */
            $stmt = $pdo->prepare("
                INSERT INTO checklists 
                (id_grua, id_usuario, id_turno, horometro_inicial, estado_final, observacion_general)
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $id_grua,
                $_SESSION['id_usuario'],
                $id_turno,
                $horometro,
                $estado_final,
                $observacion_general
            ]);

            /* Se obtiene el id del checklist recién creado */
            $id_checklist = $pdo->lastInsertId();

            /* Se guardan las respuestas de cada punto del checklist */
            if (isset($_POST['respuesta']) && is_array($_POST['respuesta'])) {
                foreach ($_POST['respuesta'] as $id_item => $respuesta) {
                    $observacion = $_POST['observacion'][$id_item] ?? '';

                    $det = $pdo->prepare("
                        INSERT INTO detalle_checklist 
                        (id_checklist, id_item, respuesta, observacion)
                        VALUES (?, ?, ?, ?)
                    ");

                    $det->execute([
                        $id_checklist,
                        $id_item,
                        $respuesta,
                        $observacion
                    ]);
                }
            }

            /* Se actualiza el horómetro actual de la grúa */
            $upd = $pdo->prepare("
                UPDATE gruas 
                SET horometro_actual = ? 
                WHERE id_grua = ?
            ");
            $upd->execute([$horometro, $id_grua]);

            /* Si todo salió bien, se confirma el registro */
            $pdo->commit();

            $mensaje = 'Checklist registrado correctamente.';

        } catch (Exception $e) {
            /* Si algo falla, no se guarda nada incompleto */
            $pdo->rollBack();
            $mensaje = 'Error al registrar el checklist.';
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
    <title>Checklist Diario - Control Grúa</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>

<!-- Barra superior con nombre del sistema, usuario conectado y cierre de sesión -->
<header class="topbar">
    <h1>Control Grúa</h1>
    <div>
        <span><?= htmlspecialchars($_SESSION['nombre']) ?> | <?= htmlspecialchars($_SESSION['rol']) ?></span>
        <a href="../logout.php">Cerrar sesión</a>
    </div>
</header>

<!-- Contenido principal del módulo -->
<main class="contenedor">
    <h2>Registro de Checklist Diario</h2>
    <p>Formulario para registrar la revisión diaria de la grúa, turno y horómetro actual.</p>

    <a href="../dashboard.php" class="volver">Volver al panel</a>

    <!-- Mensaje de resultado al guardar -->
    <?php if ($mensaje): ?>
        <div class="alerta-ok"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <!-- Formulario principal del checklist -->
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

        <label>Turno</label>
        <select name="id_turno" required>
            <option value="">Seleccione turno</option>
            <?php foreach ($turnos as $t): ?>
                <option value="<?= $t['id_turno'] ?>">
                    <?= htmlspecialchars($t['nombre_turno']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Horómetro actual</label>
        <input type="number" step="0.1" name="horometro" required>

        <h3>Ítems del checklist</h3>

        <!-- Se muestran todos los puntos que debe revisar el operador -->
        <?php foreach ($items as $item): ?>
            <div class="item-check">
                <p>
                    <strong><?= htmlspecialchars($item['seccion']) ?>:</strong>
                    <?= htmlspecialchars($item['descripcion']) ?>
                </p>

                <label>Respuesta</label>
                <select name="respuesta[<?= $item['id_item'] ?>]" required>
                    <option value="Conforme">Conforme</option>
                    <option value="No conforme">No conforme</option>
                    <option value="No aplica">No aplica</option>
                </select>

                <label>Observación</label>
                <input 
                    type="text" 
                    name="observacion[<?= $item['id_item'] ?>]" 
                    placeholder="Agregar observación si corresponde"
                >
            </div>
        <?php endforeach; ?>

        <label>Estado final de la grúa</label>
        <select name="estado_final" required>
            <option value="">Seleccione estado final</option>
            <option value="Operativa">Operativa</option>
            <option value="Con observación">Con observación</option>
            <option value="Fuera de servicio">Fuera de servicio</option>
        </select>

        <label>Observación general</label>
        <textarea 
            name="observacion_general" 
            placeholder="Ingrese observación general si corresponde"
        ></textarea>

        <button type="submit">Guardar Checklist</button>
    </form>
</main>

<!-- Archivo de validaciones del formulario -->
<script src="../assets/js/validaciones.js"></script>
</body>
</html>