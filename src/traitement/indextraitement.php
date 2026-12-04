<?php
// Récupère les salles (thèmes) et les inventions validées pour la page d'accueil.
// Filtre facultatif : index.php?theme=ID

require_once __DIR__ . "/../bdd/connexion_bdd.php";

$themes = $pdo->query("SELECT id_theme, nom FROM theme ORDER BY id_theme")->fetchAll(PDO::FETCH_ASSOC);

$themeChoisi = 0;
if (isset($_GET["theme"]) && is_string($_GET["theme"])) {
    $valeur = filter_var($_GET["theme"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    if ($valeur !== false) {
        $themeChoisi = $valeur;
    }
}

$sql = "SELECT f.id_faits, f.titre, f.description_faits, f.annee_faits, f.image, f.est_ephemere,
               t.nom AS theme,
               GROUP_CONCAT(TRIM(CONCAT(a.prenom, ' ', a.nom)) SEPARATOR ', ') AS auteurs
        FROM faits f
        JOIN theme t ON t.id_theme = f.ref_theme
        LEFT JOIN realiser r ON r.ref_faits = f.id_faits
        LEFT JOIN auteur a ON a.id_auteur = r.ref_auteur
        WHERE f.est_valide = 1";
$parametres = [];
if ($themeChoisi > 0) {
    $sql .= " AND f.ref_theme = :theme";
    $parametres["theme"] = $themeChoisi;
}
$sql .= " GROUP BY f.id_faits ORDER BY f.annee_faits, f.titre";

$requete = $pdo->prepare($sql);
$requete->execute($parametres);
$faits = $requete->fetchAll(PDO::FETCH_ASSOC);
