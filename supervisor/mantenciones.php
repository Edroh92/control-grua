<?php
/* edroh :) */

/* 
   Módulo para registrar mantenciones.
   Este módulo lo usa el supervisor para dejar registro de mantenciones
   preventivas o correctivas realizadas a las grúas.
*/

require_once '../includes/auth.php';
soloSupervisor();
require_once '../config/db.php';

/* Variable para mostrar mensajes al usuario */
$mensaje = '';

/* Se cargan las grúas disponibles para seleccionarlas en el formulario */
$gruas = $pdo->query("
    SELECT id_grua, numero_interno, modelo 
    FROM gruas 
    ORDER BY numero_interno
")->fetchAll(PDO::FETCH_ASSOC);

/* 
   Se cargan las fallas que siguen abiertas.
   Esto sirve para asociar una mantención a una falla reportada.
*/
$fallas = $pdo->query("
    SELECT f.id_falla, f.descripcion, g.numero_interno
    FROM fallas f
    INNER JOIN gruas g ON f.id_grua = g.id_grua
    WHERE f.estado_falla <> 'Cerrada'
    ORDER BY f.fecha_hora DESC
")->fetchAll(PDO::FETCH_ASSOC);

/* Si se envía el formulario, se procesan los datos ingresados */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_grua = $_POST['id_grua'] ?? '';
    $id_falla = !empty($_POST['id_falla']) ? $_POST['id_falla'] : null;
    $tipo_mantencion = $_POST['tipo_mantencion'] ?? '';
    $trabajo_realizado = trim($_POST['trabajo_realizado'] ?? '');
    $responsable = trim($_POST['responsable'] ?? '');
    $estado = $_POST['estado'] ?? '';

    /* Se revisa que los campos obligatorios estén completos */
    if (!empty($id_grua) && !empty($tipo_mantencion) && !empty($trabajo_realizado) && !empty($responsable) && !empty($estado)) {
        try {
            /* Se prepara el registro de la mantención */
            $stmt = $pdo->prepare("
                INSERT INTO mantenciones 
                (id_grua, id_falla, tipo_mantencion, trabajo_realizado, responsable, estado)
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            /* Se guarda la mantención en la base de datos */
            $stmt->execute([
                $id_grua,
                $id_falla,
                $tipo_mantencion,
                $trabajo_realizado,
                $responsable,
                $estado
            ]);

            /* 
               Si la mantención se cierra y tenía una falla asociada,
               también se deja cerrada la falla.
            */
            if ($estado === 'Cerrada' && $id_falla !== null) {
                $updFalla = $pdo->prepare("
                    UPDATE fallas 
                    SET estado_falla = 'Cerrada'
                    WHERE id_falla = ?
                ");
                $updFalla->execute([$id_falla]);
            }

            /* Si la mantención queda cerrada, se guarda la fecha de cierre */
            if ($estado === 'Cerrada') {
                $fechaCierre = $pdo->prepare("
                    UPDATE mantenciones
                    SET fecha_cierre = NOW()
                    WHERE id_mantencion = LAST_INSERT_ID()
                ");
                $fechaCierre->execute();
            }

            $mensaje = 'Mantención registrada correctamente.';

        } catch (Exception $e) {
            /* Si ocurre un error, se muestra un mensaje simple */
            $mensaje = 'Error al registrar la mantención.';
        }
    } else {
        $mensaje = 'Debe completar todos los campos obligatorios.';
    }
}

/* 
   Se obtiene el historial de mantenciones registradas.
   Se une con la tabla grúas para mostrar número interno y modelo.
*/
$mantenciones = $pdo->query("
    SELECT 
        m.id_mantencion,
        m.fecha_ingreso,
        m.tipo_mantencion,
        m.trabajo_realizado,
        m.responsable,
        m.estado,
        g.numero_interno,
        g.modelo
    FROM mantenciones m
    INNER JOIN gruas g ON m.id_grua = g.id_grua
    ORDER BY m.fecha_ingreso DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mantenciones - Control Grúa</title>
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
    <h2>Registro de Mantenciones</h2>
    <p>Formulario para registrar mantenciones preventivas o correctivas asociadas a las grúas.</p>

    <a href="../dashboard.php" class="volver">Volver al panel</a>

    <!-- Mensaje que aparece al guardar o si falta algún dato -->
    <?php if ($mensaje): ?>
        <div class="alerta-ok"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <!-- Formulario para registrar una mantención -->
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

        <label>Falla asociada</label>
        <select name="id_falla">
            <option value="">Sin falla asociada</option>
            <?php foreach ($fallas as $f): ?>
                <option value="<?= $f['id_falla'] ?>">
                    <?= htmlspecialchars($f['numero_interno'] . ' - ' . substr($f['descripcion'], 0, 80)) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Tipo de mantención</label>
        <select name="tipo_mantencion" required>
            <option value="">Seleccione tipo</option>
            <option value="Preventiva">Preventiva</option>
            <option value="Correctiva">Correctiva</option>
        </select>

        <label>Trabajo realizado</label>
        <textarea 
            name="trabajo_realizado" 
            required 
            placeholder="Ejemplo: Se revisa fuga de aceite y se deja equipo operativo."
        ></textarea>

        <label>Responsable</label>
        <input 
            type="text" 
            name="responsable" 
            required 
            placeholder="Ejemplo: Técnico Linde"
        >

        <label>Estado</label>
        <select name="estado" required>
            <option value="">Seleccione estado</option>
            <option value="Abierta">Abierta</option>
            <option value="Cerrada">Cerrada</option>
        </select>

        <button type="submit">Guardar Mantención</button>
    </form>

    <h3>Historial de mantenciones</h3>

    <!-- Tabla con las mantenciones ya registradas -->
    <div class="tabla-responsive">
        <table>
            <thead>
                <tr>
                    <th>Fecha ingreso</th>
                    <th>Grúa</th>
                    <th>Tipo</th>
                    <th>Trabajo realizado</th>
                    <th>Responsable</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mantenciones as $m): ?>
                    <tr>
                        <td><?= htmlspecialchars($m['fecha_ingreso']) ?></td>
                        <td><?= htmlspecialchars($m['numero_interno'] . ' - ' . $m['modelo']) ?></td>
                        <td><?= htmlspecialchars($m['tipo_mantencion']) ?></td>
                        <td><?= htmlspecialchars($m['trabajo_realizado']) ?></td>
                        <td><?= htmlspecialchars($m['responsable']) ?></td>
                        <td><?= htmlspecialchars($m['estado']) ?></td>
                    </tr>
                <?php endforeach; ?>

                <!-- Mensaje si todavía no hay mantenciones registradas -->
                <?php if (count($mantenciones) === 0): ?>
                    <tr>
                        <td colspan="6">No existen mantenciones registradas.</td>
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