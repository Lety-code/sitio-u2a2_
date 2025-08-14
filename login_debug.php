<?php
/**
 * login_debug.php
 * Igual que el login, pero imprime qué se recupera de la BD y el resultado de password_verify.
 * URL: http://localhost/maqueta/login_debug.php
 */
require_once __DIR__.'/config.php';
header('Content-Type: text/html; charset=utf-8');

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function clean($s){ return trim($s ?? ''); }
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }

$errores = []; $debug = [];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $token = $_POST['csrf'] ?? '';
  if (!hash_equals($_SESSION['csrf'], $token)) { $errores[] = "CSRF inválido"; }
  $idusuario = clean($_POST['idusuario'] ?? '');
  $pass      = clean($_POST['pass'] ?? '');

  try {
    $stmt = $pdo->prepare("SELECT idusuario, nombre, tipo, pass_hash FROM dbo.usuarios WHERE idusuario = ?");
    $stmt->execute([$idusuario]);
    $row = $stmt->fetch();
    $debug['posted'] = ['idusuario'=>$idusuario, 'pass_length'=>strlen($pass)];
    $debug['db_row'] = $row ? ['idusuario'=>$row['idusuario'],'tipo'=>$row['tipo'],'hash_start'=>substr($row['pass_hash'],0,20),'hash_len'=>strlen($row['pass_hash'])] : null;
    if ($row){
      $ok = password_verify($pass, $row['pass_hash']);
      $debug['verify'] = $ok ? 'OK' : 'FAIL';
      if ($ok){
        $_SESSION['user'] = ['idusuario'=>$row['idusuario'],'nombre'=>$row['nombre'],'tipo'=>$row['tipo']];
        session_regenerate_id(true);
        header("Location: index.php"); exit;
      } else {
        $errores[] = "Credenciales inválidas (verify: FAIL)";
      }
    } else {
      $errores[] = "Usuario no encontrado";
    }
  } catch (Throwable $e) {
    $errores[] = "Error: ".$e->getMessage();
  }
}
?>
<!doctype html>
<html lang="es">
<meta charset="utf-8">
<title>Login (debug)</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
  body{font-family:system-ui,Segoe UI,Arial,sans-serif;margin:20px;line-height:1.4}
  .box{max-width:520px;border:1px solid #ddd;border-radius:10px;padding:16px;background:#fff}
  label{display:block;margin-top:10px}
  input{width:100%;padding:8px;border:1px solid #ccc;border-radius:6px}
  button{margin-top:12px;padding:10px 14px;border:none;border-radius:8px;background:#800000;color:#fff;cursor:pointer}
  pre{background:#f6f8fa;padding:10px;border-radius:8px;overflow:auto}
  .bad{color:#a00}
</style>

<h1>Login (debug)</h1>
<div class="box">
  <?php if ($errores): ?>
    <div class="bad"><strong><?php echo h(implode(' | ', $errores)); ?></strong></div>
  <?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf" value="<?php echo h($_SESSION['csrf']); ?>">
    <label for="idusuario">IDUsuario</label>
    <input id="idusuario" name="idusuario" value="<?php echo isset($idusuario)?h($idusuario):''; ?>" required>
    <label for="pass">Contraseña</label>
    <input id="pass" name="pass" type="password" required>
    <button type="submit">Entrar</button>
    <p>Prueba con <strong>0000</strong> / <strong>Progweb2#</strong></p>
  </form>
</div>

<?php if (!empty($debug)): ?>
  <h2>Debug</h2>
  <pre><?php echo h(json_encode($debug, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE)); ?></pre>
<?php endif; ?>
</html>
