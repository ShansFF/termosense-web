<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
date_default_timezone_set("America/Chihuahua");

if (empty($_POST['cor']) || empty($_POST['nom'])) {
    die("Error: faltan datos del formulario.");
}

$cor = $_POST["cor"];
$nom = $_POST["nom"];
$pas = bin2hex(random_bytes(16));

$host    = 'localhost';
$db      = 'temperatura';
$user    = 'root';
$pass    = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);

    $stmt = $pdo->prepare("SELECT nombre FROM usuarios WHERE email = ?");
    $stmt->execute([$cor]);
    $row = $stmt->fetch();

    if ($row) {
        echo "Correo ya existe a nombre de: " . $row['nombre'];
        exit;
    }

    $sql  = "INSERT INTO usuarios (email, password, nombre) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$cor, $pas, $nom]);

    echo "Usuario registrado correctamente. Contraseña: " . $pas;

} catch (\PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>