<?php
// views/llista.php
// Vista: mostra la taula completa de videojocs amb el nom del desenvolupador.

require_once '../config/db.php';
require_once '../model/videojoc_db.php';

// Obtenim tots els jocs (amb JOIN al desenvolupador)
$jocs = obtenirTotsElsJocs($pdo);

include 'header.php';
?>

<h2>Catàleg complet de videojocs</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Títol</th>
            <th>Gènere</th>
            <th>Preu</th>
            <th>Llançament</th>
            <th>Desenvolupador</th>
            <th>Accions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($jocs as $joc): ?>
        <tr>
            <td><?= $joc['id'] ?></td>
            <td><?= htmlspecialchars($joc['titol']) ?></td>
            <td><?= htmlspecialchars($joc['genere']) ?></td>
            <td><?= number_format($joc['preu'], 2) ?> €</td>
            <td><?= date('d/m/Y', strtotime($joc['data_llancament'])) ?></td>
            <td>
                <?php if ($joc['desenvolupador']): ?>
                    <span class="badge"><?= htmlspecialchars($joc['desenvolupador']) ?></span>
                <?php else: ?>
                    <em style="color:#aaa;">No assignat</em>
                <?php endif; ?>
            </td>
            <td>
                <a class="btn-editar" href="formulari_joc.php?id=<?= $joc['id'] ?>">Editar</a>
                <a class="btn-perill"
                   href="../actions/esborrar_joc.php?id=<?= $joc['id'] ?>"
                   onclick="return confirm('Segur que vols eliminar aquest joc?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>
