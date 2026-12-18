<?php
// ===== PARTIE SERVEUR : traite la requête AJAX (POST) et renvoie du JSON (cours ch.8, slides 81, 98) =====
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Retrieving row primary key ID sent via HTTP POST for deletion (slides 21-22, 71, 102, 104)
    $id=$_POST["valId"];

    // On renvoie des données brutes JSON au lieu de rediriger vers index.php
    header('Content-Type: application/json; charset=utf-8');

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

    // rowCount() = nombre de lignes supprimées (0 si l'id n'existe pas)
    echo json_encode(["success" => true, "deleted" => $stmt->rowCount()]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CRUD-Persons - Suppression</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

        <!-- onsubmit appelle supprimer() ; "return false" => pas de rechargement de la page -->
        <form id="form_suppr" onsubmit="return supprimer()">

                <label class="form_label" for="id">ID:</label>
                <!-- Primary key identifier input (slides 21-22, 102) -->
                <input type="number" id="id" name="valId" min="0" required/>
<br><br>
                <!-- Submit button triggering the AJAX request -->
                <input type="submit" value="Delete"/>

           <!-- Client-side navigation back to index.php (slide 93) -->
           <button type="button" class="btn_consol" onclick="window.location.href='../index.php'">Retour</button>
        </form>

        <!-- Message de confirmation mis à jour par JavaScript (DOM) -->
        <p id="message"></p>

<script>
// ===== PARTIE CLIENT : AJAX (cours ch.8, slides 44-80) =====

// 1- Un événement se produit : submit du formulaire
function supprimer() {
    var id = document.getElementById("id").value;

    // 2- On crée un objet XMLHttpRequest (slide 72)
    var xhr = new XMLHttpRequest();

    // open() : requête POST vers supprimer.php (slide 73)
    xhr.open("POST", "supprimer.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    // onreadystatechange : appelée quand la réponse arrive (slide 74)
    xhr.onreadystatechange = function () {
        // readyState == 4 : requête terminée (slide 77) ; status == 200 : OK (slide 78)
        if (xhr.readyState == 4) {
            if (xhr.status == 200) {
                var rep = JSON.parse(xhr.responseText);   // JSON.parse (slides 60-63)
                if (rep.deleted > 0) {
                    afficherMessage("Personne " + id + " supprimée", "green");
                } else {
                    afficherMessage("Aucune personne avec l'id " + id, "red");
                }
                document.getElementById("form_suppr").reset();
            } else {
                afficherMessage("Erreur lors de la suppression", "red");
            }
        }
    };

    // 3- send() : envoie la requête avec l'id (slide 75)
    xhr.send("valId=" + encodeURIComponent(id));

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