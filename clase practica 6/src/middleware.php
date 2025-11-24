<?php
function require_login() {
  if (empty($_SESSION['user'])) {
    header('Location: /login.php'); exit;
  }
}

function require_role(array $allowed_role_ids) {
  require_login();
  $role = $_SESSION['user']['role_id'] ?? null;
  if (!in_array($role, $allowed_role_ids, true)) {
    http_response_code(403);
    echo "Acceso denegado.";
    exit;
  }
}
session_start();
require_once __DIR__ . '/../src/middleware.php';
require_role([1,2]); 
