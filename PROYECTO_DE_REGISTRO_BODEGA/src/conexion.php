<?php
$host = 'db'; // Nombre del servicio de PostgreSQL en docker-compose
$port = '5432';
$dbname = 'bodega_db';
$user = 'admin';
$password = 'Managua2025';

$max_attempts = 5;
$attempt = 0;

while ($attempt < $max_attempts) {
    try {
        $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        break; // conexión exitosa
    } catch (PDOException $e) {
        $attempt++;
        if ($attempt >= $max_attempts) {
            die("Error de conexión: " . $e->getMessage());
        }
        sleep(3); // espera 3 segundos antes de reintentar
    }
}
?>
