<?php
// Fonctions communes à toutes les pages.
// A inclure en tout premier (avant tout affichage) : démarre la session.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Encode un texte pour l'afficher dans du HTML.
function e($texte)
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, "UTF-8");
}

// Redirection POST / Redirect / GET.
function rediriger($url)
{
    header("Location: " . $url, true, 303);
    exit;
}

// Récupère un champ texte envoyé en POST, nettoyé avec trim().
function champ_post($nom)
{
    if (isset($_POST[$nom]) && is_string($_POST[$nom])) {
        return trim($_POST[$nom]);
    }
    return "";
}

function est_connecte()
{
    return isset($_SESSION["id_utilisateur"]);
}

function est_admin()
{
    return est_connecte() && !empty($_SESSION["est_admin"]);
}

// Bloque l'accès à une page réservée aux utilisateurs connectés.
function exiger_connexion()
{
    if (!est_connecte()) {
        rediriger("connexion.php?erreur=connexion_requise");
    }
}

function exiger_admin()
{
    exiger_connexion();
    if (!est_admin()) {
        rediriger("index.php?erreur=acces_refuse");
    }
}

// Jeton CSRF pour protéger les formulaires POST.
function jeton_csrf()
{
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

function champ_csrf()
{
    return '<input type="hidden" name="csrf" value="' . e(jeton_csrf()) . '">';
}

function csrf_valide()
{
    return isset($_POST["csrf"], $_SESSION["csrf"])
        && is_string($_POST["csrf"])
        && hash_equals($_SESSION["csrf"], $_POST["csrf"]);
}

// Affiche un message connu à partir d'un code passé dans l'URL (?message=... ou ?erreur=...).
function afficher_message_get($messages)
{
    foreach (["message" => "message_succes", "erreur" => "message_erreur"] as $cle => $classe) {
        if (isset($_GET[$cle]) && is_string($_GET[$cle]) && isset($messages[$_GET[$cle]])) {
            echo '<p class="' . $classe . '">' . e($messages[$_GET[$cle]]) . '</p>';
        }
    }
}

// Affiche une liste d'erreurs de validation.
function afficher_erreurs($erreurs)
{
    foreach ($erreurs as $erreur) {
        echo '<p class="message_erreur">' . e($erreur) . '</p>';
    }
}
