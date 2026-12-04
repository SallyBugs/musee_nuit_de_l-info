<?php
$titre ="" ;
$descr ="";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
if (!isset($_POST["titre"])) {
    echo "manque quelque chose genre titre";
}
elseif (!isset($_POST["descriptif"])) {
    echo "manque descr";
}elseif(isset($_POST["titre"]) && isset($_POST["descriptif"]) ){
    $titre = trim($_POST['titre']);
    $descr = trim($_POST['descriptif']);
    if (empty($titre) || empty($descr)) {
        echo "tricheman";
    } else {
        echo $titre . "=" . $descr ;
    }
} 
} else {
    echo "formulaire non soumis";
}


?>