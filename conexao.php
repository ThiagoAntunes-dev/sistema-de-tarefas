<?php
$host = 'localhost';
$dbname = 'tarefas';
$user = 'root'; // Altere se o usuário do seu banco for diferente
$pass = 'ceub123456';     // Altere se houver senha no seu banco

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro de conexão: " . $e->getMessage());
}
?>