<?php

// Ici on utilise des précision pour notre connecteur à la BD, vu dans la page 80
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_persons";
$port = 3306;

$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;

// Ici on utilise la création d'une instance de classe PDO, vu dans la page 82
$pdo = new PDO($dsn, $user, $password);

// Ici on contruit la requête SQL, vu dans la page 83
$stmt = $pdo->query("SELECT * FROM PERSON ORDER BY id");
$total = 0;
$lignes = 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des personnes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <table>
        <tr>
            <th>Id</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Points</th>
        </tr>
        <?php
        // Ici on récupère les résultats pour les afficher, vu dans la page 84 
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
            $lignes++;
            $total += (int) $row['points'];
            ?>
            <tr>
                <td><?php echo $row['id'] ?></td>
                <td><?php echo htmlspecialchars($row['nom'] ?? '') ?></td>
                <td><?php echo htmlspecialchars($row['prenom'] ?? '') ?></td>
                <td><?php echo $row['points'] ?></td>
            </tr>
        <?php
        }
        ?>
    </table>

    <div class="resume">
        <p><?php echo $lignes ?> ligne(s)</p>
        <p>Total point(s) = <?php echo $total ?></p>
    </div>

    <div class="boutons">
        <a href="dataJson.php"><button style="background: rgb(190, 140, 0);">Console</button></a>
        <a href="formDelete.php"><button style="background: red;">Supprimer</button></a>
        <a href="formUpdate.php"><button style="background: rgb(76, 147, 195);">Modifier</button></a>
        <a href="formAdd.php"><button style="background: rgb(72, 154, 109);">Ajouter</button></a>
    </div>
</div>
</body>
</html>