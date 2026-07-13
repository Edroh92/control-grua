<?php
/* edroh :) */

/* 
   Este archivo se usa para controlar el acceso al sistema.
   Revisa si el usuario tiene sesión iniciada y también valida el rol.
*/

/* Si todavía no existe una sesión activa, se inicia una */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* 
   Si no hay usuario conectado, se envía al login.
   Esto evita que alguien entre directo escribiendo la URL.
*/
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../login.php");
    exit;
}

/* 
   Esta función deja entrar solo a usuarios con rol Supervisor.
   Si entra otro perfil, lo devuelve al panel principal.
*/
function soloSupervisor() {
    if ($_SESSION['rol'] !== 'Supervisor') {
        header("Location: ../dashboard.php");
        exit;
    }
}

/* 
   Esta función deja entrar solo a usuarios con rol Operador.
   Si entra otro perfil, lo devuelve al panel principal.
*/
function soloOperador() {
    if ($_SESSION['rol'] !== 'Operador') {
        header("Location: ../dashboard.php");
        exit;
    }
}