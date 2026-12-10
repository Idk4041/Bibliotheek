<?php
$gebruiker = ini_get('mysqli.default_user');
$wachtwoord = ini_get('mysqli.default_pw');

try {
    $conn = new mysqli('mysql', $gebruiker, $wachtwoord, 'bibliotheek');
    $conn->set_charset('utf8mb4');
} catch (Exception $e) {
    error_log($e);
    exit('Geen verbinding met de database');
}

return $conn;
