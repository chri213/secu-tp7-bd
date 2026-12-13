<?php

// Retrieving form values sent via HTTP POST (slides 71, 91)
$nom=$_POST["valNom"];
$prenom=$_POST["valPrenom"];
$points=$_POST["valPoints"];

// PDO configuration parameters (host, credentials, database name, port) (slides 80-81, 91)
$host ="localhost";
$user ="root";
$password ="";
$dbname ="db_persons";
$port = 3306;

// Data Source Name (DSN) for MySQL connection (slides 80, 91)
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;
// PDO instance creating connection to MySQL SGBD (slides 80, 82, 91)
$pdo = new PDO($dsn, $user, $password);
// SQL DML INSERT query with named parameters (slides 46, 91)
$sql="INSERT INTO person (nom, prenom, points) VALUES (:nom, :prenom, :points)";
// Preparing parameterized SQL statement via PDO::prepare() (slide 91)
$stmt = $pdo->prepare($sql);
// Executing prepared statement with bound parameter values (CRUD Create) (slides 91, 105)
$stmt->execute([":nom"=>$nom,":prenom"=>$prenom, ":points"=>$points,]);

// HTTP redirect to index.php after insertion (slide 93)
header('location: index.php');
exit;
?>