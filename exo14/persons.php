<?php

// PDO connection configuration parameters (host, credentials, database name, port) (slides 80-81)
$host ="localhost";
$user ="root";
$password ="";
$dbname ="db_persons";
$port = 3306;

// Data Source Name (DSN) string for MySQL connection (slide 80)
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;
// PDO instance establishing connection to MySQL SGBD (slides 80, 82)
$pdo = new PDO($dsn, $user, $password);
// SQL DML SELECT query execution via PDO::query() (CRUD Read) (slides 46, 80, 83, 105)
$stmt = $pdo->query("SELECT * FROM person");







?>










<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<!-- HTML table dynamically generated from database rows (slides 74, 85) -->
<table border="1">
    
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>preom</th>
            <th>note</th>
        </tr>
    </thead>
    <tbody>
        <!-- PDOStatement::fetch() with PDO::FETCH_ASSOC iterating over rows (slides 83-85) -->
        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
            <!-- PHP echo outputting row column values into table cells (slides 84-85) -->
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['nom']; ?></td>
            <td><?php echo $row['prenom']; ?></td>
           <td><?php echo $row['points']; ?></td>

        </tr>
        <?php endwhile; ?>
    </tbody>
</table>



</body>
</html>