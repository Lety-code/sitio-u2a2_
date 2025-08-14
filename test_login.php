<?php
/**
 * test_login.php
 * Comprueba password_verify leyendo el hash desde la BD para el usuario que indiques.
 * URL: http://localhost/maqueta/test_login.php
 */
require_once __DIR__.'/config.php';
header('Content-Type: text/html; charset=utf-8');
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

$id = $_POST['idusuario'] ?? '';
$pw = $_POST['pass'] ?? '';
$msg = ''; $err = '';

if ($_SERVER['REQUEST_METHOD']==='POST') {
  try {
    $stmt = $pdo->prepare("SELECT idusuario, nombre, tipo, pass_hash FROM dbo.usuarios WHERE idusuario = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) {
      $msg = "No existe el usuario ".h($id);
    } else {
      $ok = password_verify($pw, $row['pass_hash']);
      $msg = $ok ? "OK: password_verify coincidió" : "FAIL: password_verify NO coincidió";
    }
  } catch (Throwable $e) {
    $err = $e->getMessage();
  }
}
?>
<!doctype html>
<html lang="es">
<meta charset="utf-8">
<title>Test de Login (password_verify)</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
  body{font-family:system-ui,Segoe UI,Arial,sans-serif;margin:20px;line-height:1.4}
  .box{max-width:520px;border:1px solid #ddd;border-radius:10px;padding:16px;background:#fff}
  label{display:block;margin-top:10px}
  input{width:100%;padding:8px;border:1px solid #ccc;border-radius:6px}
  button{margin-top:12px;padding:10px 14px;border:none;border-radius:8px;background:#800000;color:#fff;cursor:pointer}
  .ok{color:#080}
  .bad{color:#a00}
  .muted{color:#666}
</style>

<h1>Test de Login (password_verify)</h1>
<div class="box">
  <form method="post">
    <label for="idusuario">IDUsuario</label>
    <input id="idusuario" name="idusuario" value="<?php echo h($id); ?>" required>
    <label for="pass">Contraseña</label>
    <input id="pass" name="pass" type="password" required>
    <button type="submit">Probar</button>
    <p class="muted">Prueba con <strong>0000</strong> o <strong>9999</strong> y contraseña <strong>Progweb2#</strong>.</p>
  </form>
  <?php if ($msg): ?>
    <p class="<?php echo (strpos($msg,'OK')===0?'ok':'bad'); ?>"><strong><?php echo $msg; ?></strong></p>
  <?php endif; ?>
  <?php if ($err): ?>
    <p class="bad"><strong>Error:</strong> <?php echo h($err); ?></p>
  <?php endif; ?>
</div>
</html>
