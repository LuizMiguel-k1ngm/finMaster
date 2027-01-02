<?php

$config = parse_ini_file(__DIR__ . '/../../.env');

$host = $config['HOST'];
$port = $config['PORT'];
$dbname = $config['DB_NAME'];
$user = $config['USER'];
$password = $config['PASSWORD'];

$dsn = "pgsql:host=$host;port=$port;dbname=$dbname";

try {

    $conn = new PDO($dsn, $user, $password);

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {

    die("Erro ao conectar com o banco: " . $e->getMessage());
}
