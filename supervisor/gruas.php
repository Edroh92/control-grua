<?php
/* edroh :) */

/* 
   Módulo para gestionar las grúas del sistema.
   Este módulo lo usa solamente el supervisor.
*/

require_once '../includes/auth.php';
soloSupervisor();
require_once '../config/db.php';

/* Variable para mostrar mensajes al usuario */
$mensaje = '';

/* Se cargan los tipos de grúa para el formulario */
$tipos = $pdo->query("
    SELECT id_tipo, nombre_tipo 
    FROM tipos_grua 
    ORDER BY nombre_tipo
")->fetchAll(PDO::FETCH_ASSOC);

/* Se cargan las áreas disponibles */
$areas = $pdo->query("
    SELECT id_area, nombre_area 
    FROM areas 
    ORDER BY nombre_area
")->fetchAll(PDO::FETCH_ASSOC);

/* Se cargan los estados posibles de las grúas */
$estados = $pdo->query("
    SELECT id_estado, nombre_estado 
    FROM estados_grua 
    ORDER BY id_estado
")->fetchAll(PDO::FETCH_ASSOC);

/* Si se envía el formulario, se registran los datos de la grúa */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero_interno = trim($_POST['numero_interno'] ?? '');
    $modelo = trim($_POST['modelo'] ?? '');
    $id_tipo = $_POST['id_tipo'] ?? '';
    $id_area = $_POST['id_area'] ?? '';
    $id_estado = $_POST['id_estado'] ?? '';
    $horometro_actual = $_POST['horometro_actual'] ?? 0;

    /* Se revisa que los datos obligatorios estén completos */
    if (!empty($numero_interno) && !empty($modelo) && !empty($id_tipo) && !empty($id_area) && !empty($id_estado)) {
        try {
            /* Se prepara el registro de la nueva grúa */
            $stmt = $pdo->prepare("
                INSERT INTO gruas 
                (numero_interno, modelo, id_tipo, id_area, id_estado, horometro_actual)
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            /* Se guarda la grúa en la base de datos */
            $stmt->execute([
                $numero_interno,
                $modelo,
                $id_tipo,
                $id_area,
                $id_estado,
                $horometro_actual
            ]);

            $mensaje = 'Grúa registrada correctamente.';

        } catch (Exception $e) {
            /* Este mensaje puede aparecer si el número interno ya está registrado */
            $mensaje = 'Error al registrar la grúa. Puede que el número interno ya exista.';
        }
    } else {
        $mensaje = 'Debe completar todos los campos obligatorios.';
    }
}

/* 
   Se obtiene el listado de grúas registradas.
   Se unen las tablas para mostrar tipo, área y estado con sus nombres.
*/
$gruas = $pdo->query("
    SELECT 
        g.id_grua,
        g.numero_interno,
        g.modelo,
        g.horometro_actual,
        tg.nombre_tipo,
        a.nombre_area,
        eg.nombre_estado
    FROM gruas g
    INNER JOIN tipos_grua tg ON g.id_tipo = tg.id_tipo
    INNER JOIN areas a ON g.id_area = a.id_area
    INNER JOIN estados_grua eg ON g.id_estado = eg.id_estado
    ORDER BY g.numero_interno
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Grúas - Control Grúa</title>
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
    <h2>Gestión de Grúas</h2>
    <p>Módulo para registrar y revisar los equipos rodantes considerados en el sistema.</p>

    <a href="../dashboard.php" class="volver">Volver al panel</a>

    <!-- Mensaje que aparece después de guardar o si ocurre algún error -->
    <?php if ($mensaje): ?>
        <div class="alerta-ok"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <!-- Formulario para registrar una nueva grúa -->
    <form method="POST" class="formulario">
        <label>Número interno de grúa</label>
        <input 
            type="text" 
            name="numero_interno" 
            required 
            placeholder="Ejemplo: 19302"
        >

        <label>Modelo</label>
        <input 
            type="text" 
            name="modelo" 
            required 
            placeholder="Ejemplo: H20T Horquilla simple"
        >

        <label>Tipo de grúa</label>
        <select name="id_tipo" required>
            <option value="">Seleccione tipo</option>
            <?php foreach ($tipos as $tipo): ?>
                <option value="<?= $tipo['id_tipo'] ?>">
                    <?= htmlspecialchars($tipo['nombre_tipo']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Área asignada</label>
        <select name="id_area" required>
            <option value="">Seleccione área</option>
            <?php foreach ($areas as $area): ?>
                <option value="<?= $area['id_area'] ?>">
                    <?= htmlspecialchars($area['nombre_area']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Estado de la grúa</label>
        <select name="id_estado" required>
            <option value="">Seleccione estado</option>
            <?php foreach ($estados as $estado): ?>
                <option value="<?= $estado['id_estado'] ?>">
                    <?= htmlspecialchars($estado['nombre_estado']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Horómetro actual</label>
        <input 
            type="number" 
            step="0.1" 
            name="horometro_actual" 
            required 
            placeholder="Ejemplo: 150.5"
        >

        <button type="submit">Guardar Grúa</button>
    </form>

    <h3>Listado de grúas registradas</h3>

    <!-- Tabla con las grúas que ya están registradas -->
    <div class="tabla-responsive">
        <table>
            <thead>
                <tr>
                    <th>Número interno</th>
                    <th>Modelo</th>
                    <th>Tipo</th>
                    <th>Área</th>
                    <th>Estado</th>
                    <th>Horómetro</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($gruas as $g): ?>
                    <tr>
                        <td><?= htmlspecialchars($g['numero_interno']) ?></td>
                        <td><?= htmlspecialchars($g['modelo']) ?></td>
                        <td><?= htmlspecialchars($g['nombre_tipo']) ?></td>
                        <td><?= htmlspecialchars($g['nombre_area']) ?></td>
                        <td><?= htmlspecialchars($g['nombre_estado']) ?></td>
                        <td><?= htmlspecialchars($g['horometro_actual']) ?></td>
                    </tr>
                <?php endforeach; ?>

                <!-- Mensaje si todavía no hay grúas registradas -->
                <?php if (count($gruas) === 0): ?>
                    <tr>
                        <td colspan="6">No existen grúas registradas.</td>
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