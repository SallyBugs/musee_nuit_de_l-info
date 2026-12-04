<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifieruneidee</title>
</head>

<body>
    <h2>modifier une idée</h2>
    <form method="POST" action="../src/traitement/modifieruneideetraitement.php">
        <label for="modifier"> Modifier  le Titre</label>
        <input type="text" name="modifiertitre" id="modifiertitre">
<br> <br>
        <label for="description"> Modifier  la Description</label>
        <input type="text" name="modifierdescription" id="modifierdescription" >
        <br> <br> 
        <button type="submit">modifier l'idée</button>

 <input type="hidden" name="id" value="<?=($_GET['id'] ?? '') ?>">
    </form>
</body>

</html>