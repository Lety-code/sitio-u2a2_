<?php
function clean($s) { return trim($s ?? ''); }
function csrf_token() { if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); } return $_SESSION['csrf']; }
function csrf_check($token) { return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token ?? ''); }
function is_logged() { return !empty($_SESSION['user']); }
function user()      { return $_SESSION['user'] ?? null; }
function is_ES()     { return is_logged() && user()['tipo']==='ES'; }
function is_CE()     { return is_logged() && user()['tipo']==='CE'; }
