<?php
ini_set('display_errors',1);
error_reporting(E_ALL);
include(__DIR__ . "/../config.php");
session_start();

if(isset($_POST['login'])){
  $user = trim($_POST['username'] ?? '');
  $pass = trim($_POST['password'] ?? '');

  // prepared statement untuk mencegah SQLi
  $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ? LIMIT 1");
  $stmt->bind_param("s", $user);
  $stmt->execute();
  $res = $stmt->get_result();

  if($res && $res->num_rows === 1){
    $row = $res->fetch_assoc();

    // Jika password di DB plaintext (lab), gunakan:
    if($pass === $row['password']){
      $_SESSION['user'] = $row['username'];
      $_SESSION['role'] = $row['role'];
      echo "<p style='color:green;'>Login berhasil (secure)!</p>";
    }
    // Jika password di-hash (production), gunakan password_verify:
    elseif(password_verify($pass, $row['password'])){
      $_SESSION['user'] = $row['username'];
      $_SESSION['role'] = $row['role'];
      echo "<p style='color:green;'>Login berhasil (secure, hashed)!</p>";
    } else {
      echo "<p style='color:red;'>Login gagal (secure)!</p>";
    }
  } else {
    echo "<p style='color:red;'>Login gagal (secure)!</p>";
  }
}
?>
<form method="POST">
  <input name="username" placeholder="Username"><br>
  <input name="password" type="password" placeholder="Password"><br>
  <button name="login">Login</button>
</form>
