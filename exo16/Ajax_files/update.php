<?php
// ===== PARTIE SERVEUR : traite la requête AJAX (POST) et renvoie du JSON (cours ch.8, slides 81, 98) =====
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Retrieving form values sent via HTTP POST for row update (slides 71, 97-98)
    $id=$_POST["valId"];
    $nom=$_POST["valNom"];
    $prenom=$_POST["valPrenom"];
    $points=$_POST["valPoints"];

    // On renvoie des données brutes JSON au lieu de rediriger vers index.php
    header('Content-Type: application/json; charset=utf-8');

    // PDO configuration parameters (host, credentials, database name, port) (slides 80-81, 98)
    $host ="localhost";
    $user ="root";
    $password ="";
    $dbname ="db_persons";
    $port = 3306;

    // Data Source Name (DSN) for MySQL connection (slides 80, 98)
    $dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;
    // PDO instance creating connection to MySQL SGBD (slides 80, 82, 98)
    $pdo = new PDO($dsn, $user, $password);
    // SQL DML UPDATE query with named parameters filtering by primary key id (slides 21-22, 46, 98)
    $sql=" UPDATE person SET nom=:nom, prenom=:prenom, points=:points WHERE (id=:id)";
    // Preparing parameterized SQL statement via PDO::prepare() (slide 98)
    $stmt = $pdo->prepare($sql);
    // Executing prepared statement with bound parameter values (CRUD Update) (slides 98, 105)
    $stmt->execute([":id"=>$id,":nom"=>$nom,":prenom"=>$prenom, ":points"=>$points,]);

    // On vérifie que l'id existe : on renvoie le résultat en JSON
    // (rowCount() = 0 si l'id n'existe pas, ou si les valeurs sont identiques)
    echo json_encode(["success" => true, "updated" => $stmt->rowCount()]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier</title>
</head>
<body>

<!-- onsubmit appelle modifier() ; "return false" empêche l'envoi classique => la page ne se recharge pas -->
<form id="form_modif" onsubmit="return modifier()">

<label >id:</label>
<!-- Primary key identifier input (slides 21-22, 97-98) -->
<input type="number" name="valId" id="form_Id" required/></br></br>


<label >Nom:</label>
<input type="text" name="valNom" id="form_Nom" required/></br></br>
<label >Prenom:</label>
<input type="text" name="valPrenom" id="form_Prenom" required/></br></br>

<label >points:</label>
<input type="number" name="valPoints" id="form_Points" required/></br></br>

<!-- Submit button triggering the AJAX request -->
<input type="submit" value="Edit"/>
<!-- Client-side navigation back to index.php (slide 93) -->
<button type="button" class="btn_consol" onclick="window.location.href='../index.php'">Retour</button>

</form>

<!-- Message de confirmation mis à jour par JavaScript (DOM) -->
<p id="message"></p>

<script>
// ===== PARTIE CLIENT : AJAX (cours ch.8, slides 44-80) =====

// 1- Un événement se produit : submit du formulaire
function modifier() {
    // Récupération des valeurs saisies
    var id = document.getElementById("form_Id").value;
    var nom = document.getElementById("form_Nom").value;
    var prenom = document.getElementById("form_Prenom").value;
    var points = document.getElementById("form_Points").value;

    // 2- On crée un objet XMLHttpRequest (slide 72)
    var xhr = new XMLHttpRequest();

    // open() : requête POST vers modifier.php (slide 73)
    xhr.open("POST", "../updatePerson.php", true);
    // En POST, on précise le format des données envoyées (comme un formulaire classique)
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    // onreadystatechange : appelée quand la réponse arrive (slide 74)
    xhr.onreadystatechange = function () {
        // readyState == 4 : requête terminée (slide 77) ; status == 200 : OK (slide 78)
        if (xhr.readyState == 4) {
            if (xhr.status == 200) {
                var rep = JSON.parse(xhr.responseText);   // JSON.parse (slides 60-63)
                if (rep.updated > 0) {
                    afficherMessage("Personne " + id + " modifiée", "green");
                    document.getElementById("form_modif").reset();
                } else {
                    afficherMessage("Aucune modification (id " + id + " introuvable ou valeurs identiques)", "red");
                }
            } else {
                afficherMessage("Erreur lors de la modification", "red");
            }
        }
    };

    // 3- send() : envoie la requête avec les données (slide 75)
    xhr.send("valId=" + encodeURIComponent(id) +
             "&valNom=" + encodeURIComponent(nom) +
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