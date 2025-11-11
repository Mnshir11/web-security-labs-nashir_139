<form method="POST">
  <input name="comment" placeholder="Masukkan komentar">
  <button>Kirim</button>
</form>
<?php
if($_POST){
  echo "<p>Komentar Anda: ".$_POST['comment']."</p>";
}
?>
