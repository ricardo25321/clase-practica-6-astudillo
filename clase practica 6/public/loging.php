<?php
session_start();
require_once __DIR__ . '/../src/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email']);
  $password = $_POST['password'];

  $stmt = $pdo->prepare("SELECT id, password, role_id, name FROM users WHERE email = ?");
  $stmt->execute([$email]);
  $user = $stmt->fetch();

  if ($user && password_verify($password, $user['password'])) {
    session_regenerate_id(true);
    $_SESSION['user'] = [
      'id' => $user['id'],
      'name' => $user['name'],
      'role_id' => $user['role_id']
    ];
    header('Location: index.php'); exit;
  } else {
    $error = "Credenciales inválidas.";
  }
}
?>

