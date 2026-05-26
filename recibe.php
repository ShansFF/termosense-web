<?php
$ubicacion = $_POST["ubi"] ?? null;
$tem       = $_POST["tem"] ?? null;
$email     = $_POST["cor"] ?? null;
$pas       = $_POST["pas"] ?? null;

date_default_timezone_set('America/Chihuahua');
$fecha = date("Y-m-d H:i:s");

// Si falta algo, imprimimos qué nos llegó y qué no
if (empty($ubicacion) || empty($tem) || empty($email) || empty($pas)) {
    echo "Llego -> ubi:'$ubicacion' | tem:'$tem' | cor:'$email' | pas:'$pas' ";
    die("Error: Faltan datos.");
}

$host    = 'localhost';
$db      = 'temperatura';
$user    = 'root';
$pass    = ''; // Si tu MySQL de XAMPP tiene contraseña, ponla aquí
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);

    $stmt = $pdo->prepare("SELECT nombre FROM usuarios WHERE email = ? AND password = ?");
    $stmt->execute([$email, $pas]);

    if ($row = $stmt->fetch()) {
        $stmt2 = $pdo->prepare("INSERT INTO temperaturas (temperatura, fecha_hora, id_lugar) VALUES (?, ?, ?)");
        $stmt2->execute([$tem, $fecha, $ubicacion]);
        echo "Registro insertado con exito.";
    } else {
        echo "ERROR EN EL EMAIL O PASSWORD";
    }

} catch (\PDOException $e) {
    echo "Error de BD: " . $e->getMessage();
}
?>