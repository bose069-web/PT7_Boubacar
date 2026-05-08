<?php
// config/db.php
// Fitxer de connexió a la base de dades mitjançant PDO

$host    = 'db';         // Nom del servei Docker (o 'localhost' si no uses Docker)
$db      = 'asix';       // Nom de la base de dades
$user    = 'root';       // Usuari de MariaDB
$pass    = 'root';       // Contrasenya
$charset = 'utf8mb4';    // Joc de caràcters

// DSN (Data Source Name): indica el tipus de BD, host, nom i charset
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// Opcions recomanades per a PDO:
// - ERRMODE_EXCEPTION: llança excepcions en cas d'error SQL (millor que silenciar-los)
// - DEFAULT_FETCH_MODE: retorna les files com arrays associatius per defecte
// - EMULATE_PREPARES false: usa prepared statements reals del servidor (més segur)
$opcions = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // Creem l'objecte PDO amb el DSN, usuari, contrasenya i opcions
    $pdo = new PDO($dsn, $user, $pass, $opcions);
} catch (PDOException $e) {
    // Si la connexió falla, aturem l'execució i mostrem l'error
    die("Error de connexió a la base de dades: " . $e->getMessage());
}
?>
