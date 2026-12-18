<?php
// ===== PARTIE SERVEUR : service qui renvoie les données BRUTES en JSON (cours ch.8, slides 81, 98) =====
// Si la page est appelée avec ?json=1 (requête AJAX), on renvoie du JSON au lieu d'une page HTML
if (isset($_GET["json"])) {

    // Content-Type: application/json => celui qui consomme sait à quoi s'attendre (slide 57)
    header('Content-Type: application/json; charset=utf-8');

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

    $persons = [];
    $sum = 0;
    // PDOStatement::fetch() with PDO::FETCH_ASSOC and loop over rows (slides 83-85)
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $persons[] = $row;
        $sum += $row['points'];
    }

    // Encodage en JSON (slide 55) : tableau de personnes + nombre de lignes + total des points
    echo json_encode(["persons" => $persons, "lignes" => count($persons), "points" => $sum]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="style.css">
    <title>Lire</title>
</head>
<!-- Au chargement de la page, on récupère les données en AJAX -->
<body onload="actualiser()">
<div id="table_container">
 <!-- Tableau HTML rempli par JavaScript à partir des données JSON (slides 64-65) -->
 <table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>prenom</th>
            <th>points</th>
        </tr>
    </thead>
    <!-- tbody vide : JavaScript y insère les <tr> -->
    <tbody id="tbody_persons"></tbody>
</table>
        <div id="container_summary">
            <p id="p1">0 ligne(s)</p>
            <p id="p2"></p>
            <p id="p3">Total point(s)= 0</p>
        </div>

        <div id="container_btn">
            <!-- Click => actualiser() => requête AJAX, sans recharger la page (slide 70) -->
            <button type="button" class="btn_consol" onclick="actualiser()">Actualiser</button>
            <!-- Client-side navigation back to index.php (slide 93) -->
            <button type="button" class="btn_consol" onclick="window.location.href='../index.php'">Retour</button>
        </div>
</div>

<script>
// ===== PARTIE CLIENT : AJAX (cours ch.8, slides 44-80) =====

// 1- Un événement JavaScript se produit (click sur Actualiser / chargement de la page)
function actualiser() {
    // 2- On crée un objet XMLHttpRequest (slide 72)
    var xhr = new XMLHttpRequest();

    // open() : initialise une requête GET vers le service JSON (slide 73)
    xhr.open("GET", "lire.php?json=1", true);

    // onreadystatechange : fonction appelée lorsque la réponse arrive (slide 74)
    xhr.onreadystatechange = function () {
        // readyState == 4 : requête terminée (slide 77) ; status == 200 : code HTTP OK (slide 78)
        if (xhr.readyState == 4 && xhr.status == 200) {
            doGetPersons(xhr.responseText);
        }
    };

    // 3- send() : envoie la requête (slide 75)
    xhr.send();
}

// Traitement de la réponse (slides 76, 79, 80)
function doGetPersons(reponse) {
    // responseText = texte JSON ; JSON.parse le transforme en objet/tableau (slides 60-63)
    var data = JSON.parse(reponse);
    var persons = data.persons;     // tableau persons[] (slide 64)

    // Parcourir persons[] et insérer autant de <tr> dans le tableau HTML (slides 65, 80)
    var tbody = document.getElementById("tbody_persons");
    tbody.innerHTML = "";

    for (var i = 0; i < persons.length; i++) {
        var tr = document.createElement("tr");
        var valeurs = [persons[i].id, persons[i].nom, persons[i].prenom, persons[i].points];
        var classes = ["col_number", "col_text", "col_text", "col_number"];

        for (var j = 0; j < valeurs.length; j++) {
            var td = document.createElement("td");
            td.className = classes[j];
            td.textContent = valeurs[j];
            tr.appendChild(td);
        }
        tbody.appendChild(tr);
    }

    // Mise à jour du résumé (nombre de lignes + total des points)
    document.getElementById("p1").textContent = data.lignes + " ligne(s)";
    document.getElementById("p3").textContent = "Total point(s)= " + data.points;
}
</script>
</body>
</html>