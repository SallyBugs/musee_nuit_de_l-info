<?php
require_once("../bdd/bdd.php");
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: inscription.php");
    exit;
}
if (!isset(
    $_POST["nom"],
    $_POST["prenom"],
    $_POST["email"],
    $_POST["mot_de_passe"],
    $_POST["confirmation"]
)) {
    header("Location: inscription.php?erreur=champs_manquants");
    exit;
}

$nom = trim($_POST["nom"]);
$prenom = trim($_POST["prenom"]);
$email = trim($_POST["email"]);
$motDePasse = $_POST["mot_de_passe"];
$confirmation = $_POST["confirmation"];
if ($nom === "" || $prenom === "" || $email === "") {
    header("Location: inscription.php?erreur=champs_vides");
    exit;
}
if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    header("Location: inscription.php?erreur=email_invalide");
    exit;
}
if (strlen($motDePasse) < 8) {
    header("Location: inscription.php?erreur=mdp_court");
    exit;
}
if ($motDePasse !== $confirmation) {
    header("Location: inscription.php?erreur=confirmation");
    exit;
}

$hachage = password_hash($motDePasse, PASSWORD_DEFAULT);
$sql = "INSERT INTO utilisateur (nom, prenom, email, mdp)
 VALUES (:nom, :prenom, :email, :mdp)";
$requete = $pdo->prepare($sql);
try {
    $requete->execute([
        "nom" => $nom,
        "prenom" => $prenom,
        "email" => $email,
        "mdp" => $hachage
    ]);
} catch (PDOException $e) {
    // Exemple pédagogique : erreur de doublon ou erreur SQL.
    // Ne pas afficher le détail technique à l’utilisateur.
    header("Location: inscription.php?erreur=inscription_impossible");
    exit;
}
header("Location: ../../public/login.php?message=inscription_ok", true, 303);
exit;
