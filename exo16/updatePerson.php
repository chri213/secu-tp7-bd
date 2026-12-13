<?php
// Retrieving form values sent via HTTP POST for row update (slides 71, 97-98)[cite: 71, 97, 98]
$id=$_POST["valId"];
$nom=$_POST["valNom"];
$prenom=$_POST["valPrenom"];
$points=$_POST["valPoints"];

// PDO configuration parameters (host, credentials, database name, port) (slides 80-81, 98)[cite: 80, 81, 98]
$host ="localhost";
$user ="root";
$password ="";
$dbname ="db_persons";
$port = 3306;

// Data Source Name (DSN) for MySQL connection (slides 80, 98)[cite: 80, 98]
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;
// PDO instance creating connection to MySQL SGBD (slides 80, 82, 98)[cite: 80, 82, 98]
$pdo = new PDO($dsn, $user, $password);
// SQL DML UPDATE query with named parameters filtering by primary key id (slides 21-22, 46, 98)[cite: 21, 22, 46, 98]
$sql=" UPDATE person SET nom=:nom, prenom=:prenom, points=:points WHERE (id=:id)";
// Preparing parameterized SQL statement via PDO::prepare() (slide 98)[cite: 98]
$stmt = $pdo->prepare($sql);
// Executing prepared statement with bound parameter values (CRUD Update) (slides 98, 105)[cite: 98, 105]
$stmt->execute([":id"=>$id,":nom"=>$nom,":prenom"=>$prenom, ":points"=>$points,]);

// HTTP redirect to index.php after update (slides 93, 98)[cite: 93, 98]
header('location: index.php');
exit;
?>