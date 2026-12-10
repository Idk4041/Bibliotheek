<?php
require 'partials/functies.php';
alleen_klant();
$melding = $fout = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_controle();
    $conn = require 'partials/dbconnection.php';
    $titel = trim($_POST['titel'] ?? '');
    $auteur = trim($_POST['auteur'] ?? '');

    if ($titel === '' || iconv_strlen($titel) > 45 || iconv_strlen($auteur) > 45) {
        $fout = 'Titel is verplicht; titel en auteur mogen maximaal 45 tekens zijn.';
    } else {
        $stmt = $conn->prepare('INSERT INTO boek (klant_id, titel, auteur) VALUES (?, ?, ?)');
        $stmt->bind_param('iss', $_SESSION['klant_id'], $titel, $auteur);
        $stmt->execute();
        $melding = 'Boek toegevoegd: ' . $titel;
    }
}

kop('Boek toevoegen');
?>
<?php if ($melding): ?><p class="goed"><?= e($melding) ?></p><?php endif; ?>
<?php if ($fout): ?><p class="fout"><?= e($fout) ?></p><?php endif; ?>
<form method="POST">
  <?= csrf_veld() ?>
  <input type="text" name="titel" placeholder="Titel" maxlength="45" required>
  <input type="text" name="auteur" placeholder="Auteur" maxlength="45">
  <button>Toevoegen</button>
</form>
<?php voet(); ?>
