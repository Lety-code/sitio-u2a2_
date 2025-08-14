<?php
/**
 * seed_usuarios.php
 * Inserta los usuarios 0000 y 9999 con contraseña 'Progweb2#' (hash bcrypt) en la BD 'institucion'.
 * Usa la conexión de config.php (PDO_SQLSRV).
 *
 * Colócalo en: C:\xampp\htdocs\maqueta\seed_usuarios.php
 * Ejecuta una sola vez desde el navegador: http://localhost/maqueta/seed_usuarios.php
 */

header('Content-Type: text/plain; charset=utf-8');
require_once __DIR__ . '/config.php';

try {
  // Crear tabla si no existe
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

  $hash = '$2y$10$Fh7g7qX7XG7x5nBf3KpU2OH4bF84.lK1J8rW2c1tYB7Q8aL1Jf5s2'; // bcrypt de 'Progweb2#'

  $rows = [
    ['0000','Usuario Estudiante','ES',$hash],
    ['9999','Usuario Centro','CE',$hash],
  ];

  $ins = $pdo->prepare("IF NOT EXISTS (SELECT 1 FROM dbo.usuarios WHERE idusuario = ?)
                        INSERT INTO dbo.usuarios (idusuario, nombre, tipo, pass_hash)
                        VALUES (?, ?, ?, ?)");

  foreach ($rows as $r) {
    [$idusuario,$nombre,$tipo,$pass_hash] = $r;
    // Ejecuta con parámetros en el orden que espera el IF NOT EXISTS + INSERT (idusuario repetido para WHERE y para VALUES)
    $ins->execute([$idusuario, $idusuario, $nombre, $tipo, $pass_hash]);
    echo "Asegurado usuario $idusuario ($tipo)\n";
  }

  $count = (int)$pdo->query("SELECT COUNT(*) FROM dbo.usuarios")->fetchColumn();
  echo "Total de filas en dbo.usuarios: $count\n";
  echo "Listo. Por seguridad, elimina este archivo cuando termines.\n";

} catch (Throwable $e) {
  http_response_code(500);
  echo "Error: " . $e->getMessage();
}
