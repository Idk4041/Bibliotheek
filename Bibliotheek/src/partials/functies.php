<?php
session_start();

// Veilig tekst tonen (tegen XSS).
function e($tekst) {
    return htmlspecialchars((string) $tekst, ENT_QUOTES, 'UTF-8');
}

// Verborgen veld en controle tegen CSRF.
function csrf_veld() {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

function csrf_controle() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        exit('Ongeldig formulier, ga terug en probeer het opnieuw.');
    }
}

// Alleen de ingelogde klant mag verder.
function alleen_klant() {
    if (!isset($_SESSION['klant_id'])) {
        header('Location: login.php');
        exit;
    }
}

function kop($titel) {
    echo '<!DOCTYPE html><html lang="nl"><head><meta charset="UTF-8">'
       . '<meta name="viewport" content="width=device-width, initial-scale=1.0">'
       . '<title>' . e($titel) . '</title><link rel="stylesheet" href="css/style.css"></head><body><main>';
    if (isset($_SESSION['klant_id'])) {
        echo '<nav><a href="admin.php">Uitleningen</a> <a href="boek_toevoegen.php">Boek toevoegen</a> '
           . '<a href="logout.php">Uitloggen</a></nav>';
    }
    echo '<h1>' . e($titel) . '</h1>';
}

function voet() {
    echo '</main></body></html>';
}
