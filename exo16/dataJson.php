<?php
// Set the response header to JSON with UTF-8 encoding (HTTP response / server-side output, slides 70, 74, 88)
header('Content-Type: application/json; charset=utf-8');

// Database connection parameters for Exercise 16 (MySQL on localhost:3306) (slides 59, 64-66, 80-81)
$host = "localhost";
$dbname = "db_persons";
$port = 3306;
$user = "root";
$password = "";

// PHP exception handling block wrapping PDO database operations (slide 80)
try {
    // Build the DSN string and instantiate the PDO connection (slides 80, 82)
    $dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";port=" . $port . ";charset=utf8";
    $pdo = new PDO($dsn, $user, $password);

    // Configure PDO to throw exceptions on errors and fetch associative arrays by default (slides 80, 84)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Query all rows from the person table (SQL DML SELECT via PDO::query(), slides 46, 80, 83)
    $stmt = $pdo->query("SELECT id, nom, prenom, points FROM person");

    // Initialize the associative array for persons keyed by 'nom', row counter, and points total (slides 19, 84)
    $data = [];
    $lignes = 0;
    $totalPoints = 0;

    // Loop through each retrieved row from the person table (PDOStatement::fetch(), slides 83-85)
    while ($row = $stmt->fetch()) {
        // Associative array column access from fetched row (slides 19, 84-85)
        $nom = $row['nom'];
        $prenom = $row['prenom'];

        // Convert points to float/int so numeric values serialize cleanly in JSON (table schema points type, slides 19, 48)
        $points = is_numeric($row['points']) ? (float)$row['points'] : 0;
        if ((int)$points == $points) {
            $points = (int)$points;
        }

        // Store entry keyed by 'nom' matching the screenshot structure (associative array / table data, slides 19, 84)
        $data[$nom] = [
            "prenom" => $prenom,
            "points" => $points
        ];

        // Increment row count and accumulate total points (CRUD Read aggregation, slides 84, 105)
        $lignes++;
        $totalPoints += $points;
    }

    // Preserve integer formatting if the total has no fractional part (slide 19)
    if ((int)$totalPoints == $totalPoints) {
        $totalPoints = (int)$totalPoints;
    }

    // Build the final response payload (server-side response data, slides 70, 74)
    $response = [
        "data" => $data,
        "lignes" => $lignes,
        "points" => $totalPoints
    ];

    // Encode and output the JSON string (HTTP response / server output, slides 70, 74, 88)
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    
    
// Catch PDOException thrown on database connection or query failure (slides 80, 82-83)
} catch (PDOException $e) {
    // Return a JSON error message if the connection or query fails (HTTP status / response, slides 70, 80)
    http_response_code(500);
    echo json_encode([
        "error" => "Database error: " . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}