<?php
// actions/desar_dev.php
// Controlador: rep les dades del formulari de desenvolupador (POST),
// valida, executa INSERT i redirigeix al llistat de devs.

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../views/llista_devs.php");
    exit;
}

require_once '../config/db.php';
require_once '../model/desenvolupador_db.php';

// Recollim les dades del formulari
$nom  = trim($_POST['nom'] ?? '');
$pais = trim($_POST['pais'] ?? '');

// Validació: el nom és obligatori
if (empty($nom)) {
    header("Location: ../views/formulari_dev.php?error=nom_buit");
    exit;
}

// Inserim el nou desenvolupador
insertarDev($pdo, $nom, $pais);

// Redirigim al llistat de desenvolupadors
header("Location: ../views/llista_devs.php");
exit;
?>
