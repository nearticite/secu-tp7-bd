<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <form action="addPerson.php" method="POST">
    <label for="form_nom">Nom :</label>
    <input type="text" name="valNom" id="form_nom">
    <br><br>

    <label for="form_prenom">Prénom :</label>
    <input type="text" name="valPrenom" id="form_prenom">
    <br><br>

    <label for="form_points">Points :</label>
    <input type="number" name="valPoints" id="form_points">
    <br><br>

    <input type="submit" value="Insérer">
    <a href="index.php"><button type="button">Annuler</button></a>
</form>
</body>
</html>