<?php

// Retrieving row primary key ID sent via HTTP POST for deletion (slides 21-22, 71, 102, 104)
$id=$_POST["valId"];

// PDO configuration parameters (host, credentials, database name, port) (slides 80-81, 104)
$host ="localhost";
$user ="root";
$password ="";
$dbname ="db_persons";
$port = 3306;

// Data Source Name (DSN) for MySQL connection (slides 80, 104)
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;
// PDO instance creating connection to MySQL SGBD (slides 80, 82, 104)
$pdo = new PDO($dsn, $user, $password);
// SQL DML DELETE query with named parameter filtering by primary key id (slides 21-22, 46, 104)
$sql="DELETE FROM person WHERE (id=:id)";
// Preparing parameterized SQL statement via PDO::prepare() (slide 104)
$stmt = $pdo->prepare($sql);
// Executing prepared statement with bound parameter value (CRUD Delete) (slides 104-105)
$stmt->execute([":id"=>$id,]);

// HTTP redirect to index.php after deletion (slides 93, 104)
header('location: index.php');
exit;
?>