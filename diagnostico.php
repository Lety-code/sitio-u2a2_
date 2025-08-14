<?php
/**
 * diagnostico.php
 * Prueba rápida para tu sitio en: http://localhost/maqueta/diagnostico.php
 * - Verifica drivers PHP (pdo_sqlsrv/sqlsrv)
 * - Prueba conexión a SQL Server con DSN esperado
 * - Lee conteo y muestra los usuarios (0000/9999) en la BD 'institucion'
 */

header('Content-Type: text/html; charset=utf-8');

$server = 'localhost';          // Si tuvieras instancia nombrada: 'localhost\SQLEXPRESS'
$db     = 'institucion';
$user   = 'sa';
$pass   = 'MiPassword123#';

$dsn = "sqlsrv:Server=$server;Database=$db;Encrypt=Yes;TrustServerCertificate=Yes";

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

$drivers = PDO::getAvailableDrivers();
$hasPdoSqlsrv = in_array('sqlsrv', $drivers);

$diag = [
  'PHP_VERSION'         => PHP_VERSION,
  'EXT_loaded_pdo'      => extension_loaded('pdo') ? 'Yes' : 'No',
  'EXT_loaded_sqlsrv'   => extension_loaded('sqlsrv') ? 'Yes' : 'No',
  'EXT_loaded_pdo_sqlsrv' => extension_loaded('pdo_sqlsrv') ? 'Yes' : 'No',
  'PDO_drivers'         => implode(', ', $drivers),
  'DSN'                 => $dsn,
  'Server'              => $server,
  'Database'            => $db,
];

$okConn = false;
$errConn = null;
$rowCount = null;
$rows = [];

try {
  $options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
  ];
  $pdo = new PDO($dsn, $user, $pass, $options);
  $okConn = true;

  // Verificar existencia de la tabla y contar
  $pdo->exec("IF OBJECT_ID(N'dbo.usuarios', N'U') IS NULL
              BEGIN
                CREATE TABLE dbo.usuarios (
                  id INT IDENTITY(1,1) PRIMARY KEY,
                  idusuario NVARCHAR(20) NOT NULL UNIQUE,
                  nombre NVARCHAR(100) NOT NULL,
                  tipo NVARCHAR(2) NOT NULL CHECK (tipo IN ('ES','CE')),
                  pass_hash NVARCHAR(255) NOT NULL,
                  creado_en DATETIME2 DEFAULT SYSDATETIME()
                );
              END");

  $stmt = $pdo->query("SELECT COUNT(*) AS n FROM dbo.usuarios;");
  $rowCount = (int)$stmt->fetchColumn();

  $stmt = $pdo->query("SELECT TOP (10) id, idusuario, nombre, tipo, LEFT(pass_hash, 20) AS hash_inicio, creado_en
                       FROM dbo.usuarios ORDER BY id;");
  $rows = $stmt->fetchAll();
} catch (Throwable $e) {
  $errConn = $e->getMessage();
}

?><!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Diagnóstico PHP + SQL Server</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
  body{font-family:system-ui,Segoe UI,Arial,sans-serif;margin:20px;line-height:1.4}
  h1{margin:0 0 10px}
  code,pre{background:#f6f8fa;padding:2px 6px;border-radius:6px}
  table{border-collapse:collapse;width:100%;max-width:900px}
  th,td{border:1px solid #ddd;padding:8px;text-align:left}
  th{background:#fafafa}
  .ok{color:#0a0}
  .bad{color:#a00}
  .hint{color:#555}
  .box{border:1px solid #ddd;border-radius:8px;padding:12px;margin:10px 0;background:#fff}
</style>
</head>
<body>
<h1>Diagnóstico PHP + SQL Server</h1>

<div class="box">
  <h3>Configuración esperada</h3>
  <p><strong>URL del sitio:</strong> <code>http://localhost/maqueta/</code></p>
  <p><strong>Conexión:</strong> <code><?php echo h($dsn); ?></code></p>
  <ul class="hint">
    <li>Servidor: <code><?php echo h($server); ?></code></li>
    <li>Base: <code><?php echo h($db); ?></code></li>
    <li>Usuario: <code><?php echo h($user); ?></code></li>
  </ul>
</div>

<div class="box">
  <h3>Extensiones y drivers</h3>
  <table>
    <tr><th>PHP_VERSION</th><td><?php echo h($diag['PHP_VERSION']); ?></td></tr>
    <tr><th>extension_loaded('pdo')</th><td><?php echo h($diag['EXT_loaded_pdo']); ?></td></tr>
    <tr><th>extension_loaded('sqlsrv')</th><td><?php echo h($diag['EXT_loaded_sqlsrv']); ?></td></tr>
    <tr><th>extension_loaded('pdo_sqlsrv')</th><td><?php echo h($diag['EXT_loaded_pdo_sqlsrv']); ?></td></tr>
    <tr><th>PDO::getAvailableDrivers()</th><td><?php echo h($diag['PDO_drivers']); ?></td></tr>
  </table>
  <?php if (!$hasPdoSqlsrv): ?>
    <p class="bad"><strong>Falta el driver pdo_sqlsrv.</strong> Activa en php.ini: <code>extension=php_pdo_sqlsrv.dll</code> y <code>extension=php_sqlsrv.dll</code>, instala Microsoft ODBC Driver 18, y reinicia Apache (XAMPP).</p>
  <?php endif; ?>
</div>

<div class="box">
  <h3>Prueba de conexión</h3>
  <?php if ($okConn): ?>
    <p class="ok"><strong>Conexión OK.</strong></p>
    <p><strong>dbo.usuarios</strong> → total de filas: <code><?php echo (int)$rowCount; ?></code></p>
    <?php if ($rowCount === 0): ?>
      <p class="hint">La tabla existe pero está vacía. Inserta 0000/9999 desde SSMS o cambia <code>registrarse.php</code> para registrar un usuario y probar el login.</p>
    <?php else: ?>
      <table>
        <thead><tr><th>id</th><th>idusuario</th><th>nombre</th><th>tipo</th><th>hash_inicio</th><th>creado_en</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?php echo h($r['id']); ?></td>
            <td><?php echo h($r['idusuario']); ?></td>
            <td><?php echo h($r['nombre']); ?></td>
            <td><?php echo h($r['tipo']); ?></td>
            <td><?php echo h($r['hash_inicio']); ?></td>
            <td><?php echo h($r['creado_en']); ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  <?php else: ?>
    <p class="bad"><strong>Error de conexión:</strong> <?php echo h($errConn); ?></p>
    <p class="hint">Si el error es de certificado TLS, recuerda que este sitio usa <code>Encrypt=Yes;TrustServerCertificate=Yes</code>. Verifica drivers ODBC 18 y php_sqlsrv correctos.</p>
  <?php endif; ?>
</div>

<div class="box">
  <h3>Acciones rápidas</h3>
  <ol>
    <li>Coloca este archivo en <code>C:\xampp\htdocs\maqueta\diagnostico.php</code>.</li>
    <li>Abre: <a href="http://localhost/maqueta/diagnostico.php">http://localhost/maqueta/diagnostico.php</a></li>
    <li>Si <strong>CONEXIÓN OK</strong> pero <em>0 filas</em>, inserta desde SSMS:
      <pre>USE institucion;
DECLARE @h NVARCHAR(255)=N'$2y$10$Fh7g7qX7XG7x5nBf3KpU2OH4bF84.lK1J8rW2c1tYB7Q8aL1Jf5s2';
DELETE FROM dbo.usuarios WHERE idusuario IN ('0000','9999');
INSERT INTO dbo.usuarios (idusuario,nombre,tipo,pass_hash)
VALUES ('0000','Usuario Estudiante','ES',@h),('9999','Usuario Centro','CE',@h);
SELECT idusuario,nombre,tipo FROM dbo.usuarios;</pre>
    </li>
  </ol>
</div>
</body>
</html>
