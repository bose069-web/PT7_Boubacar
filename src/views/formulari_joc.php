<?php
// views/formulari_joc.php
// Vista: formulari dual per crear un nou videojoc o editar-ne un d'existent.
// Si s'envia ?id=X per GET, carreguem les dades del joc per omplir el formulari (mode edició).
// Si no hi ha ID, el formulari és buit (mode creació).

require_once '../config/db.php';
require_once '../model/videojoc_db.php';
require_once '../model/desenvolupador_db.php';

// Comprovem si estem en mode edició
$id  = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$joc = null;

if ($id > 0) {
    $joc = obtenirJocPerId($pdo, $id);
}

// Obtenim tots els desenvolupadors per al selector
$devs = obtenirTotsElsDevs($pdo);

include 'header.php';
?>

<h2><?= $joc ? 'Editar: ' . htmlspecialchars($joc['titol']) : 'Afegir un nou videojoc' ?></h2>

<?php if (isset($_GET['error'])): ?>
    <p style="color:red;">Error: tots els camps obligatoris han d'estar omplerts.</p>
<?php endif; ?>

<form action="../actions/desar_joc.php" method="POST">

    <!-- Camp ocult: si existeix un ID, l'enviem per saber que és una edició -->
    <?php if ($joc): ?>
        <input type="hidden" name="id" value="<?= $joc['id'] ?>">
    <?php endif; ?>

    <div class="form-group">
        <label for="titol">Títol del Videojoc:</label>
        <input type="text" id="titol" name="titol"
               placeholder="Ex: Elden Ring"
               value="<?= $joc ? htmlspecialchars($joc['titol']) : '' ?>"
               required>
    </div>

    <div class="form-group">
        <label for="genere">Gènere:</label>
        <input type="text" id="genere" name="genere"
               placeholder="Ex: RPG, Acció..."
               value="<?= $joc ? htmlspecialchars($joc['genere']) : '' ?>"
               required>
    </div>

    <div class="form-group">
        <label for="preu">Preu (€):</label>
        <input type="number" id="preu" name="preu"
               step="0.01" min="0"
               value="<?= $joc ? $joc['preu'] : '' ?>"
               required>
    </div>

    <div class="form-group">
        <label for="data_llancament">Data de Llançament:</label>
        <input type="date" id="data_llancament" name="data_llancament"
               value="<?= $joc ? $joc['data_llancament'] : '' ?>"
               required>
    </div>

    <div class="form-group">
        <label for="desenvolupador_id">Desenvolupador:</label>
        <select id="desenvolupador_id" name="desenvolupador_id">
            <option value="">-- Selecciona un desenvolupador --</option>
            <?php foreach ($devs as $dev): ?>
                <option value="<?= $dev['id'] ?>"
                    <?= ($joc && $joc['desenvolupador_id'] == $dev['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($dev['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit">
        <?= $joc ? 'Guardar Canvis' : 'Crear Videojoc' ?>
    </button>
</form>

<p style="text-align:center; margin-top:10px;">
    <a href="llista.php" style="color:#7f8c8d;">Cancel·lar</a>
</p>

<?php include 'footer.php'; ?>
