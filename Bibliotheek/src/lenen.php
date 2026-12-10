<?php
// Gekozen boek bevestigen met studentnummer.
require 'partials/functies.php';
$conn = require 'partials/dbconnection.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM boek WHERE boek_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$boek = $stmt->get_result()->fetch_assoc();

if (!$boek) {
    header('Location: index.php');
    exit;
}

$fout = '';
$gelukt = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_controle();
    $nummer = trim($_POST['studentnummer'] ?? '');

    // Aanname: 5 t/m 9 cijfers. Pas aan aan het echte formaat.
    if (!preg_match('/^[0-9]{5,9}$/', $nummer)) {
        $fout = 'Vul een geldig studentnummer in (5 tot 9 cijfers).';
    } else {
        $conn->begin_transaction();

        // Alleen bijwerken als het boek nog vrij is, zo kan het niet twee keer uitgeleend worden.
        $stmt = $conn->prepare("UPDATE boek SET status = 'uitgeleend' WHERE boek_id = ? AND status = 'beschikbaar'");
        $stmt->bind_param('i', $id);
        $stmt->execute();

        if ($stmt->affected_rows === 1) {
            $stmt = $conn->prepare('INSERT IGNORE INTO student (studentnummer) VALUES (?)');
            $stmt->bind_param('i', $nummer);
            $stmt->execute();

            $stmt = $conn->prepare('INSERT INTO uitlening (studentnummer, boek_id, uitleendatum) VALUES (?, ?, CURDATE())');
            $stmt->bind_param('ii', $nummer, $id);
            $stmt->execute();

            $conn->commit();
            $gelukt = true;
        } else {
            $conn->rollback();
            $fout = 'Dit boek is al uitgeleend.';
        }
    }
}

kop('Uitlenen');
?>
<p><strong><?= e($boek['titel']) ?></strong> <?= e($boek['auteur']) ?></p>

<?php if ($gelukt): ?>
  <p class="goed">Gelukt, het boek staat op jouw studentnummer.</p>
<?php else: ?>
  <?php if ($fout): ?><p class="fout"><?= e($fout) ?></p><?php endif; ?>
  <form method="POST">
    <?= csrf_veld() ?>
    <input type="text" name="studentnummer" inputmode="numeric" placeholder="Studentnummer" required>
    <button>Bevestig lenen</button>
  </form>
<?php endif; ?>
<p><a href="index.php">Terug naar zoeken</a></p>
<?php voet(); ?>
