<?php
// Archivo de ejemplo — copiar como db.php y completar con tus credenciales
// cp php/db.example.php php/db.php

$conn = oci_connect('TU_USUARIO', 'TU_PASSWORD', 'localhost/XE');

if (!$conn) {
    $e = oci_error();
    trigger_error(htmlentities($e['message'], ENT_QUOTES), E_USER_ERROR);
}
?>
