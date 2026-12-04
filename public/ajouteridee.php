<?php
session_start();
if (!isset($_SESSION["utilisateur_id"])) {
    header("Location: ../../login.php?erreur=connexion_requise");
    exit;
}
$ref_utilisateur = $_SESSION["utilisateur_id"];
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AjouterIdee</title>
</head>

<body>

    <form method="POST" action="../src/traitement/ajouterideetraitement.php">
        <label for="titre">titre : </label>
        <input type="text" name="titre" id="titre">

        <label for="description"> description :</label>
        <input type="text" name="description" id="description">

        <label for="annee"> annee :</label>
        <input type="date" name="annee" id="annee">

        <label for="theme">Thème :</label>
        <select name="ref_theme" id="theme" required>
            <option value="">-- Choisir un thème --</option>
            <option value="1">Spatial</option>
            <option value="2">Sciences</option>
            <option value="3">Art & Culture</option>
        </select>
       
        <button type="submit">Ajouter une idée </button>


    </form>


</body>

</html>