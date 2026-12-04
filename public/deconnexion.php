<?php
// Déconnexion : uniquement en POST (une simple visite ne déconnecte pas).
require_once __DIR__ . "/../src/inclusions/fonctions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !csrf_valide()) {
    rediriger("index.php");
}

$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $p = session_get_cookie_params();
    setcookie(session_name(), "", time() - 42000, $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
}
session_destroy();

rediriger("index.php?message=deconnexion_ok");
