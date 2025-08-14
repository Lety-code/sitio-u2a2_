<?php
// config.php - conexión PDO_SQLSRV a SQL Server (localhost, BD 'institucion')
$DB_SERVER = 'localhost';           // Si usas instancia nombrada: 'localhost\SQLEXPRESS'
$DB_NAME   = 'institucion';
$DB_USER   = 'sa';
$DB_PASS   = 'MiPassword123#';

$dsn = "sqlsrv:Server=$DB_SERVER;Database=$DB_NAME;Encrypt=Yes;TrustServerCertificate=Yes";

$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES => false,
];

try {
  $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
  die("Error de conexión (SQLSRV): " . $e->getMessage());
}

if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>