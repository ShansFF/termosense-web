<?php
$ubicacion = $_GET["ubi"] ?? null;
$tem       = $_GET["tem"] ?? null;
$email     = $_GET["cor"] ?? null;
$pas       = $_GET["pas"] ?? null;

date_default_timezone_set('America/Chihuahua');
$fecha = date("Y-m-d H:i:s");

if (empty($ubicacion) || empty($tem) || empty($email) || empty($pas)) {
    echo "Llego -> ubi:'$ubicacion' | tem:'$tem' | cor:'$email' | pas:'$pas'";
    die(" | Error: Faltan datos.");
}

$host    = 'localhost';
$db      = 'temperatura23060571';
$user    = 'phpmyadmin';
$pass    = 'rootroot';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);

    // 1. Verificar que el lugar exista
    $stmt = $pdo->prepare("SELECT id_lugar FROM lugares WHERE id_lugar = ?");
    $stmt->execute([$ubicacion]);
    if (!$stmt->fetch()) {
        echo "Lugar no encontrado en la base de datos";
        exit;
    }

    // 2. Autenticar usuario e insertar temperatura
    $stmt = $pdo->prepare("SELECT nombre FROM usuarios WHERE email = ? AND password = ?");
    $stmt->execute([$email, $pas]);

    if ($row = $stmt->fetch()) {
        $stmt2 = $pdo->prepare("INSERT INTO temperaturas (temperatura, fecha_hora, id_lugar) VALUES (?, ?, ?)");
        $stmt2->execute([$tem, $fecha, $ubicacion]);
        echo "Registro insertado con éxito.";
    } else {
        echo "INICIO DE SESIÓN INCORRECTO, ERROR EN LOS DATOS";
    }

} catch (\PDOException $e) {
    echo "Error de BD: " . $e->getMessage();
}
?>