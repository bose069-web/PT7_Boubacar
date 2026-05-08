<?php
// actions/desar_joc.php
// Controlador: rep les dades del formulari de videojoc (POST),
// valida, executa la consulta SQL (INSERT o UPDATE) i redirigeix.

// Només processem si la petició és POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../views/llista.php");
    exit;
}

// Carreguem la connexió PDO i les funcions del model
require_once '../config/db.php';
require_once '../model/videojoc_db.php';

// Recollim i sanejem les dades del formulari
$id               = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$titol            = trim($_POST['titol'] ?? '');
$genere           = trim($_POST['genere'] ?? '');
$preu             = (float)($_POST['preu'] ?? 0);
$data_llancament  = $_POST['data_llancament'] ?? '';
$desenvolupador_id = !empty($_POST['desenvolupador_id']) ? (int)$_POST['desenvolupador_id'] : null;

// Validació bàsica: camps obligatoris
if (empty($titol) || empty($genere) || $preu <= 0 || empty($data_llancament)) {
    header("Location: ../views/formulari_joc.php?error=camps_buits&id=$id");
    exit;
}

// Si $id > 0, és una edició; si no, és una inserció nova
if ($id > 0) {
    actualitzarJoc($pdo, $id, $titol, $genere, $preu, $data_llancament, $desenvolupador_id);
} else {
    insertarJoc($pdo, $titol, $genere, $preu, $data_llancament, $desenvolupador_id);
}

// Un cop desat, redirigim al llistat de jocs
header("Location: ../views/llista.php");
exit;
?>
