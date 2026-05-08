<?php
// model/desenvolupador_db.php
// Funcions que encapsulen totes les consultes SQL relacionades amb els desenvolupadors.

/**
 * Retorna tots els desenvolupadors de la base de dades.
 */
function obtenirTotsElsDevs($pdo) {
    $sql  = "SELECT * FROM desenvolupador ORDER BY nom ASC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

/**
 * Insereix un nou desenvolupador.
 * Usem prepared statement per protegir contra injecció SQL.
 */
function insertarDev($pdo, $nom, $pais) {
    $sql  = "INSERT INTO desenvolupador (nom, pais) VALUES (:nom, :pais)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nom'  => $nom,
        ':pais' => $pais,
    ]);
}

/**
 * Esborra un desenvolupador pel seu ID.
 * Gràcies a ON DELETE SET NULL a la BD, els jocs associats
 * quedaran amb desenvolupador_id = NULL (no s'esborraran).
 */
function esborrarDev($pdo, $id) {
    $sql  = "DELETE FROM desenvolupador WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
}
?>
