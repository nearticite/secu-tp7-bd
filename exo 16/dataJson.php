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
$stmt = $pdo->query("SELECT id, nom, prenom, points FROM person ORDER BY id");

// Ici on utilise fetchAll avec FETCH_ASSOC pour récupérer toutes les lignes, vu dans la page 84 et sur W3Schools (PHP MySQL Select Data)
$persons = $stmt->fetchAll(PDO::FETCH_ASSOC);

$points = 0;
$lignes = 0;

foreach ($persons as $person) {
    $lignes++;
    $points = $points + (int)$person['points'];
}

// Ici on utilise un json_encode, vu sur W3Schools
echo json_encode(array(
    "data"   => $persons,
    "lignes" => $lignes,
    "points" => $points
));
?>
<br>
<a href="index.php"><button style="background: #2c67e6; border-radius: 0px; color: white; font-weight: bold; padding: 6px; border: none; font-size: 15px;">Retour</button></a>