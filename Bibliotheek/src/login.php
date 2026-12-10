<?php
require 'partials/functies.php';
$fout = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_controle();
    $conn = require 'partials/dbconnection.php';

    $stmt = $conn->prepare('SELECT * FROM klant WHERE Gebruikersnaam = ?');
    $stmt->bind_param('s', $_POST['naam']);
    $stmt->execute();
    $rij = $stmt->get_result()->fetch_assoc();

    if ($rij && password_verify($_POST['wachtwoord'], $rij['wachtwoord'])) {
        session_regenerate_id(true);
        $_SESSION['klant_id'] = $rij['klant_id'];
        header('Location: admin.php');
        exit;
    }
    $fout = 'Combinatie van gebruikersnaam en wachtwoord klopt niet.';
}

kop('Inloggen');
?>
<?php if ($fout): ?><p class="fout"><?= e($fout) ?></p><?php endif; ?>
<form method="POST">
  <?= csrf_veld() ?>
  <input type="text" name="naam" placeholder="Gebruikersnaam" required>
  <input type="password" name="wachtwoord" placeholder="Wachtwoord" required>
  <button>Inloggen</button>
</form>
<?php voet(); ?>
