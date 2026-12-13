
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<!-- HTML form sending POST data to server-side PHP script for insertion (slides 71, 90-91) -->
<form action="addPerson.php"  method="POST">
<label >Nom:</label>
<!-- Form input with name attribute mapped in $_POST (slides 90-91) -->
<input type="text" name="valNom" ,id="form_Nom" required/></br></br>
<label >Prenom:</label>
<!-- Form input with name attribute mapped in $_POST (slides 90-91) -->
<input type="text" name="valPrenom",id="form_Prenom" required/></br></br>

<label >points:</label>
<!-- Form input with name attribute mapped in $_POST (slides 90-91) -->
<input type="number" name="valPoints" id="form_Points" required/></br></br>

<!-- Submit button triggering HTTP POST request (slides 71, 90-91) -->
<input type="submit" value="Submit"/>
            <!-- Bouton Retour : retour à index.php vu dans le TP slide 10-->
            <!-- Client-side navigation back to index.php (slide 93) -->
            <button type="button" class="btn_consol" onclick="window.location.href='index.php'">Retour</button>
    
</form>




</body>
</html>