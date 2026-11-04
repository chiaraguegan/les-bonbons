<?php
// Connexion locale par défaut ; variables Railway prioritaires.
$host = getenv('DB_HOST') ?: 'localhost';
$port = getenv('DB_PORT') ?: '3306';
$user = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD');
$password = $password === false ? '' : $password;
$database = getenv('DB_NAME') ?: 'bonbon';

try {
    $PDO = new PDO(
        "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4",
        $user,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $ex) {
    error_log('Connexion BDD impossible : ' . $ex->getMessage());
    http_response_code(503);
    exit('Connexion à la base de données indisponible.');
}

function dbquery($sql, $params = []) {
    global $PDO;
    $stmt = $PDO->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
