<?php
// Ici on utilise une MAJ, vu dans la page 98

$id     = $_POST["valId"];
$nom    = $_POST["valNom"];
$prenom = $_POST["valPrenom"];
$points = $_POST["valPoints"];

// Ici on utilise des précision pour notre connecteur à la BD, vu dans la page 80
$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "db_persons";
$port     = 3306;

$dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";port=" . $port;

// Ici on utilise la création d'une instance de classe PDO, vu dans la page 82
$pdo = new PDO($dsn, $user, $password);

// Ici on contruit la requête SQL, vu dans la page 83
$sql  = "UPDATE PERSON SET nom=:nom, prenom=:prenom, points=:points WHERE id=:id";
$stmt = $pdo->prepare($sql);

$stmt->execute([
    "id"     => $id,
    "nom"    => $nom,
    "prenom" => $prenom,
    "points" => $points
]);

header('Location: index.php')
exit;
?>