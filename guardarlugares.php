<?php
$lug = $_POST["lug"] ?? null;
date_default_timezone_set('America/Chihuahua');
?>

<p>datos provenientes de formulario.php</p>

<?php
if (empty($lug)) die("Falta el nombre del lugar.");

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

    $stmt = $pdo->prepare("SELECT id_lugar FROM lugares WHERE nombre = ?");
    $stmt->execute([$lug]);
    while ($row = $stmt->fetch()) {
        echo "LUGAR EXISTE";
        exit;
    }

    $stmt2 = $pdo->prepare("INSERT INTO lugares (nombre) VALUES (?)");
    $stmt2->execute([$lug]);
    echo "Registro insertado con éxito.";

} catch (\PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>