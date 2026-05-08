<?php
// views/formulari_dev.php
// Vista: formulari per afegir un nou desenvolupador.

include 'header.php';
?>

<h2>Afegir un nou Desenvolupador</h2>

<?php if (isset($_GET['error'])): ?>
    <p style="color:red;">Error: el nom del desenvolupador és obligatori.</p>
<?php endif; ?>

<form action="../actions/desar_dev.php" method="POST">

    <div class="form-group">
        <label for="nom">Nom del Desenvolupador:</label>
        <input type="text" id="nom" name="nom"
               placeholder="Ex: Nintendo"
               required>
    </div>

    <div class="form-group">
        <label for="pais">País:</label>
        <input type="text" id="pais" name="pais"
               placeholder="Ex: Japó">
    </div>

    <button type="submit">Crear Desenvolupador</button>
</form>

<p style="text-align:center; margin-top:10px;">
    <a href="llista_devs.php" style="color:#7f8c8d;">Cancel·lar</a>
</p>

<?php include 'footer.php'; ?>
