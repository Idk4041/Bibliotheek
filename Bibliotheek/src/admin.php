<?php
// Overzicht van openstaande uitleningen met inleverknop.
require 'partials/functies.php';
alleen_klant();
$conn = require 'partials/dbconnection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_controle();
    $id = (int) ($_POST['uitlening_id'] ?? 0);

    // Inleverdatum zetten en het boek weer vrijgeven.
    $stmt = $conn->prepare("UPDATE uitlening u JOIN boek b ON b.boek_id = u.boek_id
        SET u.inleverdatum = CURDATE(), b.status = 'beschikbaar'
        WHERE u.uitlening_id = ? AND u.inleverdatum IS NULL");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: admin.php');
    exit;
}

$uitleningen = $conn->query('SELECT u.uitlening_id, u.studentnummer, u.uitleendatum, b.titel
    FROM uitlening u JOIN boek b ON b.boek_id = u.boek_id
    WHERE u.inleverdatum IS NULL ORDER BY u.uitleendatum')->fetch_all(MYSQLI_ASSOC);

kop('Uitleningen');
?>
<?php if (!$uitleningen): ?>
  <p>Er zijn nu geen boeken uitgeleend.</p>
<?php else: ?>
  <table>
    <tr><th>Boek</th><th>Studentnummer</th><th>Sinds</th><th></th></tr>
    <?php foreach ($uitleningen as $u): ?>
      <tr>
        <td><?= e($u['titel']) ?></td>
        <td><?= e($u['studentnummer']) ?></td>
        <td><?= date('d-m-Y', strtotime($u['uitleendatum'])) ?></td>
        <td>
          <form method="POST">
            <?= csrf_veld() ?>
            <input type="hidden" name="uitlening_id" value="<?= (int) $u['uitlening_id'] ?>">
            <button>Ingeleverd</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
<?php endif; ?>
<?php voet(); ?>
