<?php
require_once __DIR__."/config.php";
function is_logged(){ return !empty($_SESSION['user']); }
function user(){ return $_SESSION['user'] ?? null; }
$u = user();
?><!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Inicio</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="estilos.css">
  <style>
    body{font-family:Arial,Helvetica,sans-serif;margin:0}
    .nav{display:flex;gap:1rem;align-items:center;background:#800000;color:#fff;padding:14px 20px}
    .nav a{color:#fff;text-decoration:none;font-weight:600}
    .wrap{max-width:900px;margin:24px auto;padding:0 16px}
    .card{border:1px solid #ddd;border-radius:10px;padding:18px;background:#fff}
  </style>
</head>
<body>
  <nav class="nav">
    <a href="index.php" aria-current="page">Inicio</a>
    <?php if (!is_logged()): ?>
      <a href="login.php">Iniciar sesión</a>
    <?php else: ?>
      <a href="logout.php">Salir</a>
    <?php endif; ?>
  </nav>

  <main class="wrap">
    <div class="card">
      <?php if (is_logged()): ?>
        <h1>Bienvenido/a</h1>
        <p>Has iniciado sesión como <strong><?php echo htmlspecialchars($u['nombre'] ?? $u['idusuario']); ?></strong> 
           (ID: <code><?php echo htmlspecialchars($u['idusuario']); ?></code>, tipo: <code><?php echo htmlspecialchars($u['tipo']); ?></code>).</p>
        <p><a href="logout.php">Cerrar sesión</a></p>
      <?php else: ?>
        <h1>Inicio</h1>
        <p>No has iniciado sesión. Ve a <a href="login.php">Iniciar sesión</a>.</p>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>
