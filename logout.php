<?php
/* edroh :) */

/* 
   Cierre de sesión del sistema.
   Este archivo elimina la sesión activa y devuelve al usuario al login.
*/

session_start();

/* Se eliminan todos los datos guardados en la sesión */
session_destroy();

/* Después de cerrar sesión, se envía nuevamente al login */
header("Location: login.php");
exit;