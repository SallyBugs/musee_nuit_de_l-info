<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>modifieruneidee</title>
</head>

<body>
    <?php
require_once("../bdd/bdd.php");
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST["modifiertitre"]) && isset($_POST["modifierdescription"])) {
            $titre = trim($_POST["modifiertitre"]);
            $descr = trim($_POST["modifierdescription"]);
            $id = $_POST["id"] ;
            if ($titre !== "" && $descr !== "") {
                $sql = "UPDATE idee SET titre = :titre, description = :descr WHERE id = :id ";
                $requete = $pdo->prepare($sql);
                $requete->execute([
                    "titre" => $titre,
                    "descr" => $descr,
                    "id" => $id 
                ]);
                header("Location: ../../public/listes_idee.php", true, 302);
                exit();
            }
        }
    }
    header("Location: ../../public/ajouteridee.html", true, 302);

    ?>
</body>

</html>