<?php
/**
 * probar_hash.php
 * Verifica directamente el hash guardado en dbo.usuarios y prueba password_verify('Progweb2#').
 * URL: http://localhost/maqueta/probar_hash.php
 */
header('Content-Type: text/plain; charset=utf-8');
require_once __DIR__ . '/config.php';

function check($pdo, $id, $plain) {
  echo "=== Probar usuario $id ===\n";
  $stmt = $pdo->prepare("SELECT idusuario, nombre, tipo, pass_hash, LEN(pass_hash) AS len_hash FROM dbo.usuarios WHERE idusuario = ?");
  $stmt->execute([$id]);
  $row = $stmt->fetch();
  if (!$row) { echo "No existe el usuario $id\n\n"; return; }
  echo "Hash: " . $row['pass_hash'] . "\n";
  echo "Len:  " . $row['len_hash'] . "\n";
  $ok = password_verify($plain, $row['pass_hash']);
  echo "password_verify('$plain') => " . ($ok ? "OK" : "FAIL") . "\n\n";
}

try {
  check($pdo, '0000', 'Progweb2#');
  check($pdo, '9999', 'Progweb2#');
} catch (Throwable $e) {
  echo "Error: " . $e->getMessage();
}
