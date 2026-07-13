<?php
/* edroh :) */

/* Conexión a la base de datos del sistema Control Grúa */

/* Datos de conexión local de XAMPP */
$host = 'localhost';
$dbname = 'control_grua';
$user = 'root';
$password = '';

try {
    /* Se crea la conexión con la base de datos usando PDO */
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $password
    );

    /* Esto permite controlar errores si ocurre algún problema con la base de datos */
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    /* Si falla la conexión, se muestra un mensaje simple */
    die("Error de conexión a la base de datos.");
}