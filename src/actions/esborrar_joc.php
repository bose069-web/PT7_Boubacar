<?php
// actions/esborrar_joc.php
// Controlador: rep l'ID d'un videojoc via GET, l'esborra i redirigeix.

require_once '../config/db.php';
require_once '../model/videojoc_db.php';

// Comprovem que s'ha passat un ID vàlid
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    esborrarJoc($pdo, $id);
}

// Redirigim sempre al llistat, tant si s'ha esborrat com si no
header("Location: ../views/llista.php");
exit;
?>
