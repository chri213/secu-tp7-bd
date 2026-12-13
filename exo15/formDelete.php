<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CRUD-Persons - Suppression</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
        <!--  envoi avec POST vers deletePerson.php vu dans les slides 90-93 -->
        <!-- HTML form sending POST data to server-side PHP script for deletion (slides 71, 90-91, 102) -->
        <form action="deletePerson.php" method="post">
            
                <label class="form_label" for="id">ID:</label>
                <!-- name="id" imposé par l'énoncé (TP slide 9) : sera lu avec $_POST['id'] vu dans le slide 91 -->
                <!-- Primary key identifier input mapped in $_POST for row deletion (slides 21-22, 91, 102) -->
                <input type="number" id="id" name="valId" min="0" required/>
<br><br>
                <!-- Submit button triggering HTTP POST request (slides 71, 90-91, 102) -->
                <input type="submit" value="Delete"/>
             
           <!-- Client-side navigation back to index.php (slide 93) -->
           <button type="button" class="btn_consol" onclick="window.location.href='index.php'">Retour</button>
        
    </div>
</body>
</html>
