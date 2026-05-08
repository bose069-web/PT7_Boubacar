<?php
// model/videojoc_db.php
// Funcions que encapsulen totes les consultes SQL relacionades amb els videojocs.
// Usem Prepared Statements per evitar injeccions SQL.

/**
 * Retorna tots els videojocs amb el nom del seu desenvolupador (o NULL si no en té).
 * Fem servir LEFT JOIN per incloure també els jocs sense desenvolupador assignat.
 */
function obtenirTotsElsJocs($pdo) {
    $sql = "SELECT v.id, v.titol, v.genere, v.preu, v.data_llancament,
                   d.nom AS desenvolupador
            FROM videojoc v
            LEFT JOIN desenvolupador d ON v.desenvolupador_id = d.id
            ORDER BY v.id ASC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

/**
 * Retorna un únic videojoc a partir del seu ID.
 * Usem un prepared statement amb paràmetre :id per evitar injecció SQL.
 */
function obtenirJocPerId($pdo, $id) {
    $sql  = "SELECT * FROM videojoc WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

/**
 * Insereix un nou videojoc a la base de dades.
 * Tots els paràmetres van lligats a placeholders (:titol, :genere, etc.)
 * per evitar que l'usuari pugui injectar SQL maliciós.
 */
function insertarJoc($pdo, $titol, $genere, $preu, $data_llancament, $desenvolupador_id) {
    $sql = "INSERT INTO videojoc (titol, genere, preu, data_llancament, desenvolupador_id)
            VALUES (:titol, :genere, :preu, :data_llancament, :desenvolupador_id)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':titol'            => $titol,
        ':genere'           => $genere,
        ':preu'             => $preu,
        ':data_llancament'  => $data_llancament,
        ':desenvolupador_id'=> $desenvolupador_id ?: null,
    ]);
}

/**
 * Actualitza les dades d'un videojoc existent identificat pel seu ID.
 */
function actualitzarJoc($pdo, $id, $titol, $genere, $preu, $data_llancament, $desenvolupador_id) {
    $sql = "UPDATE videojoc
            SET titol = :titol,
                genere = :genere,
                preu = :preu,
                data_llancament = :data_llancament,
                desenvolupador_id = :desenvolupador_id
            WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id'               => $id,
        ':titol'            => $titol,
        ':genere'           => $genere,
        ':preu'             => $preu,
        ':data_llancament'  => $data_llancament,
        ':desenvolupador_id'=> $desenvolupador_id ?: null,
    ]);
}

/**
 * Esborra un videojoc de la base de dades pel seu ID.
 */
function esborrarJoc($pdo, $id) {
    $sql  = "DELETE FROM videojoc WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
}
?>
