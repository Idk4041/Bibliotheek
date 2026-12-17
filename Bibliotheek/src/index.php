
<?php
// Startpagina voor studenten: boek zoeken en kiezen.
require 'partials/functies.php';
$conn = require 'partials/dbconnection.php';

$zoek = trim($_GET['zoek'] ?? '');
// TODO: filteren op titel en auteur.
$boeken = $conn->query('SELECT * FROM boek ORDER BY titel')->fetch_all(MYSQLI_ASSOC);

kop('Boek lenen');
?>
<form method="GET">
  <input type="search" name="zoek" placeholder="Zoek op titel of auteur" value="<?= e($zoek) ?>">
  <button>Zoeken</button>
</form>

<?php if (!$boeken): ?>
  <p>Geen boeken gevonden.</p>
<?php else: ?>
  <table>
    <tr><th>Titel</th><th>Auteur</th><th></th></tr>
    <?php foreach ($boeken as $boek): ?>
      <tr>
        <td><?= e($boek['titel']) ?></td>
        <td><?= e($boek['auteur']) ?></td>
        <td>
          <?php if ($boek['status'] === 'beschikbaar'): ?>
            <a class="knop" href="lenen.php?id=<?= (int) $boek['boek_id'] ?>">Kies</a>
          <?php else: ?>
            Uitgeleend
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
<?php endif; ?>
<?php voet(); ?>