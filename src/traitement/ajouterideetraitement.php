<?php
session_start();
require_once("../bdd/bdd.php");

if (!isset($_SESSION["utilisateur_id"])) {
    header("Location: ../../public/login.php?erreur=connexion_requise");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["titre"], $_POST["description"], $_POST["annee"])) {
        $titre = trim($_POST["titre"]);
        $descr = trim($_POST["description"]);
        $annee = $_POST["annee"];
        $theme = $_POST["ref_theme"];
        $ref_utilisateur = $_SESSION["utilisateur_id"];

        if ($titre !== "" && $descr !== "" && $annee !== "") {
            $sql = "INSERT INTO faits (titre, description_faits, annee_faits, ref_utilisateur,ref_theme) 
                    VALUES (:titre, :descr, :annee, :ref_utilisateur, :ref_theme)";
            $requete = $pdo->prepare($sql);
            $requete->execute([
                "titre"           => $titre,
                "descr"           => $descr,
                "annee"           => $annee,
                "ref_utilisateur" => $ref_utilisateur,
                "ref_theme" => $theme
            ]);

            header("Location: ../../public/listes_idee.php", true, 302);
            exit();
        }
    }
}

header("Location: ../../public/ajouteridee.php", true, 302);
exit();
