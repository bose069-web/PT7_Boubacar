<?php
// actions/esborrar_dev.php
// Controlador: rep l'ID d'un desenvolupador via GET, l'esborra i redirigeix.
// Gràcies a ON DELETE SET NULL a la BD, els jocs associats NO s'esborraran.

require_once '../config/db.php';
require_once '../model/desenvolupador_db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    esborrarDev($pdo, $id);
}

header("Location: ../views/llista_devs.php");
exit;
?>
