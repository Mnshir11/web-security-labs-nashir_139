<?php
ini_set('display_errors',1);
error_reporting(E_ALL);

// include path lebih aman:
include(__DIR__ . "/../config.php");

if(isset($_POST['login'])){
  $user = trim($_POST['username'] ?? '');
  $pass = trim($_POST['password'] ?? '');

  // tampilkan input untuk debugging
  echo "<p>DEBUG input: username='".htmlspecialchars($user)."' password='".htmlspecialchars($pass)."'</p>";

  $sql = "SELECT * FROM users WHERE username='$user' AND password='$pass'";
  echo "<pre>DEBUG query: $sql</pre>";

  $result = $conn->query($sql);

  // cek error koneksi / query
  if($result === false){
    echo "<p style='color:red;'>SQL Error: " . htmlspecialchars($conn->error) . "</p>";
  } else {
    echo "<p>Query berhasil, rows: " . $result->num_rows . "</p>";
  }

  if($result && $result->num_rows > 0){
    echo "<p style='color:green;'>Login berhasil!</p>";
  } else {
    echo "<p style='color:red;'>Login gagal!</p>";
  }
}
?>
<form method="POST">
  <input name="username" placeholder="Username"><br>
  <input name="password" type="password" placeholder="Password"><br>
  <button name="login">Login</button>
</form>
