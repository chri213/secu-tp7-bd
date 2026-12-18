<?php
// ===== PARTIE SERVEUR : traite la requête AJAX (POST) et renvoie du JSON (cours ch.8, slides 81, 98) =====
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Retrieving form values sent via HTTP POST (slides 71, 91)
    $nom=$_POST["valNom"];
    $prenom=$_POST["valPrenom"];
    $points=$_POST["valPoints"];

    // On renvoie des données brutes JSON au lieu de rediriger vers index.php
    header('Content-Type: application/json; charset=utf-8');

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

    // REST règle 3 : 201 CREATED pour une insertion (slide 122)
    http_response_code(201);
    echo json_encode(["success" => true, "id" => $pdo->lastInsertId()]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter</title>
</head>
<body>

<!-- onsubmit appelle ajouter() ; "return false" empêche l'envoi classique => la page ne se recharge pas -->
<form id="form_ajout" onsubmit="return ajouter()">
<label >Nom:</label>
<input type="text" name="valNom" id="form_Nom" required/></br></br>
<label >Prenom:</label>
<input type="text" name="valPrenom" id="form_Prenom" required/></br></br>

<label >points:</label>
<input type="number" name="valPoints" id="form_Points" required/></br></br>

<!-- Submit button triggering the AJAX request -->
<input type="submit" value="Submit"/>
<!-- Client-side navigation back to index.php (slide 93) -->
<button type="button" class="btn_consol" onclick="window.location.href='../index.php'">Retour</button>
</form>

<!-- Message de confirmation mis à jour par JavaScript (DOM) -->
<p id="message"></p>

<script>
// ===== PARTIE CLIENT : AJAX (slides 44-80) =====

// 1- Un événement se produit : submit du formulaire
function ajouter() {
    // Récupération des valeurs saisies
    var nom = document.getElementById("form_Nom").value;
    var prenom = document.getElementById("form_Prenom").value;
    var points = document.getElementById("form_Points").value;

    // 2- On crée un objet XMLHttpRequest (slide 72)
    var xhr = new XMLHttpRequest();

    // open() : requête POST vers ajouter.php (REST règle 2 : POST pour INSERT, slide 121)
    xhr.open("POST", "ajouter.php", true);
    // En POST, on précise le format des données envoyées (comme un formulaire classique)
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    // onreadystatechange : appelée quand la réponse arrive (slide 74)
    xhr.onreadystatechange = function () {
        // readyState == 4 : requête terminée (slide 77)
        if (xhr.readyState == 4) {
            // status == 201 : CREATED (slides 78, 122)
            if (xhr.status == 201) {
                var rep = JSON.parse(xhr.responseText);   // JSON.parse (slides 60-63)
                afficherMessage("Personne ajoutée (id = " + rep.id + ")", "green");
                document.getElementById("form_ajout").reset();   // on peut continuer à saisir sans rechargement
                document.getElementById("form_Nom").focus();
            } else {
                afficherMessage("Erreur lors de l'ajout", "red");
            }
        }
    };

    // 3- send() : envoie la requête avec les données (slide 75)
    xhr.send("valNom=" + encodeURIComponent(nom) +
             "&valPrenom=" + encodeURIComponent(prenom) +
             "&valPoints=" + encodeURIComponent(points));

    return false;   // pas de rechargement de la page
}

// Mise à jour du DOM (slide 65)
function afficherMessage(texte, couleur) {
    var p = document.getElementById("message");
    p.textContent = texte;
    p.style.color = couleur;
}
</script>
</body>
</html>