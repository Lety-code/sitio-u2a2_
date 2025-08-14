<?php
// listdir.php - lista los archivos de la carpeta actual para verificar que login.php está presente
$files = scandir(__DIR__);
header('Content-Type: text/html; charset=utf-8');
?><!doctype html><meta charset="utf-8"><title>Listado de carpeta</title>
<h1>Listado de C:\xampp\htdocs\maqueta\</h1>
<ul>
<?php foreach ($files as $f): if ($f==='.'||$f==='..') continue; ?>
  <li><?php echo htmlspecialchars($f, ENT_QUOTES, 'UTF-8'); ?></li>
<?php endforeach; ?>
</ul>
<p>Abre <a href="login.php">login.php</a> • <a href="diagnostico.php">diagnostico.php</a></p>
