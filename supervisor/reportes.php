<?php
/* edroh :) */

/* 
   Módulo de reportes del sistema.
   Esta pantalla la usa el supervisor para revisar el historial
   de checklists, fallas y mantenciones registradas.
*/

require_once '../includes/auth.php';
soloSupervisor();
require_once '../config/db.php';

/* 
   Se obtienen todos los checklists registrados.
   Se unen las tablas para mostrar grúa, operador y turno.
*/
$checklists = $pdo->query("
    SELECT 
        c.id_checklist,
        c.fecha_hora,
        c.horometro_inicial,
        c.estado_final,
        c.observacion_general,
        g.numero_interno,
        g.modelo,
        u.nombre AS operador,
        t.nombre_turno
    FROM checklists c
    INNER JOIN gruas g ON c.id_grua = g.id_grua
    INNER JOIN usuarios u ON c.id_usuario = u.id_usuario
    INNER JOIN turnos t ON c.id_turno = t.id_turno
    ORDER BY c.fecha_hora DESC
")->fetchAll(PDO::FETCH_ASSOC);

/* 
   Se obtienen las fallas y eventos reportados.
   También se muestra quién realizó el reporte.
*/
$fallas = $pdo->query("
    SELECT 
        f.id_falla,
        f.fecha_hora,
        f.tipo_evento,
        f.prioridad,
        f.descripcion,
        f.estado_falla,
        g.numero_interno,
        g.modelo,
        u.nombre AS reportado_por
    FROM fallas f
    INNER JOIN gruas g ON f.id_grua = g.id_grua
    INNER JOIN usuarios u ON f.id_usuario_reporta = u.id_usuario
    ORDER BY f.fecha_hora DESC
")->fetchAll(PDO::FETCH_ASSOC);

/* 
   Se obtienen las mantenciones registradas.
   Sirve para revisar trabajos realizados, responsables y estados.
*/
$mantenciones = $pdo->query("
    SELECT 
        m.id_mantencion,
        m.fecha_ingreso,
        m.fecha_cierre,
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

/* 
   Resumen general para mostrar los totales en las tarjetas.
   Así el supervisor puede ver rápido cuántos registros existen.
*/
$resumen = $pdo->query("
    SELECT 
        (SELECT COUNT(*) FROM checklists) AS total_checklists,
        (SELECT COUNT(*) FROM fallas) AS total_fallas,
        (SELECT COUNT(*) FROM mantenciones) AS total_mantenciones,
        (SELECT COUNT(*) FROM gruas) AS total_gruas
")->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes - Control Grúa</title>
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
    <h2>Reportes e Historial del Sistema</h2>
    <p>Vista para revisar la información registrada en checklists, fallas y mantenciones.</p>

    <a href="../dashboard.php" class="volver">Volver al panel</a>

    <!-- Tarjetas con resumen general del sistema -->
    <div class="cards">
        <div class="card">
            Checklists registrados<br>
            <strong><?= htmlspecialchars($resumen['total_checklists']) ?></strong>
        </div>

        <div class="card">
            Fallas registradas<br>
            <strong><?= htmlspecialchars($resumen['total_fallas']) ?></strong>
        </div>

        <div class="card">
            Mantenciones<br>
            <strong><?= htmlspecialchars($resumen['total_mantenciones']) ?></strong>
        </div>

        <div class="card">
            Grúas registradas<br>
            <strong><?= htmlspecialchars($resumen['total_gruas']) ?></strong>
        </div>
    </div>

    <h3>Historial de Checklists</h3>

    <!-- Tabla con los checklists registrados por los operadores -->
    <div class="tabla-responsive">
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Grúa</th>
                    <th>Operador</th>
                    <th>Turno</th>
                    <th>Horómetro</th>
                    <th>Estado final</th>
                    <th>Observación</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($checklists as $c): ?>
                    <tr>
                        <td><?= htmlspecialchars($c['fecha_hora']) ?></td>
                        <td><?= htmlspecialchars($c['numero_interno'] . ' - ' . $c['modelo']) ?></td>
                        <td><?= htmlspecialchars($c['operador']) ?></td>
                        <td><?= htmlspecialchars($c['nombre_turno']) ?></td>
                        <td><?= htmlspecialchars($c['horometro_inicial']) ?></td>
                        <td><?= htmlspecialchars($c['estado_final']) ?></td>
                        <td><?= htmlspecialchars($c['observacion_general']) ?></td>
                    </tr>
                <?php endforeach; ?>

                <!-- Mensaje si todavía no hay checklists registrados -->
                <?php if (count($checklists) === 0): ?>
                    <tr>
                        <td colspan="7">No existen checklists registrados.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <h3>Historial de Fallas y Eventos</h3>

    <!-- Tabla con fallas o eventos reportados -->
    <div class="tabla-responsive">
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Grúa</th>
                    <th>Reportado por</th>
                    <th>Tipo</th>
                    <th>Prioridad</th>
                    <th>Descripción</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($fallas as $f): ?>
                    <tr>
                        <td><?= htmlspecialchars($f['fecha_hora']) ?></td>
                        <td><?= htmlspecialchars($f['numero_interno'] . ' - ' . $f['modelo']) ?></td>
                        <td><?= htmlspecialchars($f['reportado_por']) ?></td>
                        <td><?= htmlspecialchars($f['tipo_evento']) ?></td>
                        <td><?= htmlspecialchars($f['prioridad']) ?></td>
                        <td><?= htmlspecialchars($f['descripcion']) ?></td>
                        <td><?= htmlspecialchars($f['estado_falla']) ?></td>
                    </tr>
                <?php endforeach; ?>

                <!-- Mensaje si todavía no hay fallas registradas -->
                <?php if (count($fallas) === 0): ?>
                    <tr>
                        <td colspan="7">No existen fallas registradas.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <h3>Historial de Mantenciones</h3>

    <!-- Tabla con el historial de mantenciones realizadas -->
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
                    <th>Fecha cierre</th>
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
                        <td><?= htmlspecialchars($m['fecha_cierre'] ?? 'Pendiente') ?></td>
                    </tr>
                <?php endforeach; ?>

                <!-- Mensaje si todavía no hay mantenciones registradas -->
                <?php if (count($mantenciones) === 0): ?>
                    <tr>
                        <td colspan="7">No existen mantenciones registradas.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

</body>
</html>