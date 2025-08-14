<?php
/**
 * set_passwords.php
 * Recalcula el hash de 'Progweb2#' con ESTE PHP y lo guarda para 0000 y 9999.
 * URL: http://localhost/maqueta/set_passwords.php
 */
header('Content-Type: text/plain; charset=utf-8');
require_once __DIR__.'/config.php';

try {
  // Genera hash con este PHP (garantiza compatibilidad)
  $hash = password_hash('Progweb2#', PASSWORD_DEFAULT);
  echo "Nuevo hash generado en PHP: $hash\n";

  // Asegura existencia de la tabla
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

  // Asegura existencia de 0000 y 9999
  $pdo->exec("IF NOT EXISTS (SELECT 1 FROM dbo.usuarios WHERE idusuario='0000')
                INSERT INTO dbo.usuarios (idusuario,nombre,tipo,pass_hash)
                VALUES ('0000','Usuario Estudiante','ES', '$hash');
              IF NOT EXISTS (SELECT 1 FROM dbo.usuarios WHERE idusuario='9999')
                INSERT INTO dbo.usuarios (idusuario,nombre,tipo,pass_hash)
                VALUES ('9999','Usuario Centro','CE', '$hash');");

  // Actualiza ambos con el nuevo hash
  $upd = $pdo->prepare("UPDATE dbo.usuarios SET pass_hash = ? WHERE idusuario IN ('0000','9999')");
  $upd->execute([$hash]);

  // Verifica
  $stmt = $pdo->query("SELECT idusuario, LEFT(pass_hash,20) AS hash_inicio, LEN(pass_hash) AS len_hash FROM dbo.usuarios WHERE idusuario IN ('0000','9999') ORDER BY idusuario");
  foreach ($stmt as $r) {
    echo "{$r['idusuario']} -> {$r['hash_inicio']}..., len={$r['len_hash']}\n";
  }

  echo "Listo. Prueba login con 0000/9999 y 'Progweb2#'. Luego borra este archivo por seguridad.\n";
} catch (Throwable $e) {
  http_response_code(500);
  echo "Error: ".$e->getMessage();
}
