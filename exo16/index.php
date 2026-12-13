<?php

// PDO configuration parameters (host, credentials, database name, port) (slides 80-81)
$host ="localhost";
$user ="root";
$password ="";
$dbname ="db_persons";
$port = 3306;

// Data Source Name (DSN) for MySQL connection (slide 80)
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;
// PDO instance creating connection to MySQL SGBD (slide 80, 82)
$pdo = new PDO($dsn, $user, $password);
// SQL DML SELECT query execution via PDO::query() (slide 46, 80, 83)
$stmt = $pdo->query("SELECT * FROM person");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
<div id="table_container">
 <!-- HTML table dynamically populated from database rows (slide 74, 85) -->
 <table border="1">
    
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>prenom</th>
            <th>points</th>
        </tr>
    </thead>
    <tbody>
        <!-- PDOStatement::fetch() with PDO::FETCH_ASSOC and loop over rows (slides 83-85) -->
        <?php $i = 0; $sum = 0; while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): $i++; $sum += $row['points'];  ?>
        <tr>
            <!-- PHP echo outputting row column values into table cells (slides 84-85) -->
            <td class="col_number"><?php echo $row['id']; ?></td>
            <td class="col_text"><?php echo $row['nom']; ?></td>
            <td class="col_text"><?php echo $row['prenom']; ?></td>
           <td class="col_number"><?php echo $row['points']; ?></td>

        </tr>
         
        <?php endwhile; ?>
    </tbody>
</table>
        <div id="container_summary">
            <!-- PHP echo displaying total row count (slide 84) -->
            <p id="p1"><?php echo $i; ?> ligne(s)</p>
            <p id="p2"></p>
            <!-- PHP echo displaying summed points (slide 84) -->
            <p id="p3">Total point(s)= <?php echo $sum; ?></p>
        </div>

        <div id="container_btn">
            <!--  envoi avec POST vers dataJson.php vu dans les slides 90-93 -->
            <form action="dataJson.php" method="POST" target="_blank">
                <input type="submit" value="Console Tableau" class="btn_consol">
            </form>
            <!-- HTML form sending POST request to another PHP script (slides 71, 90-93) -->
            <form action="formDelete.php" method="POST" target="_blank">
                <input type="submit" value="supprimer" class="btn_del">
            </form>

            <!-- HTML form sending POST request to another PHP script (slides 71, 90-93) -->
            <form action="formUpdate.php" method="POST" target="_blank">
                <input type="submit" value="modifier" class="btn_upd">
            </form>

            <!-- HTML form sending POST request to another PHP script (slides 71, 90-93) -->
            <form action="formAdd.php" method="POST" target="_blank">
                <input type="submit" value="ajouter" class="btn_add">
            </form>
        </div>



</body>
</html>