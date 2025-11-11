<form method="POST" enctype="multipart/form-data">
  <input type="file" name="file">
  <button name="upload">Upload</button>
</form>
<?php
if(isset($_POST['upload'])){
  move_uploaded_file($_FILES['file']['tmp_name'], $_FILES['file']['name']);
  echo "File berhasil diupload!";
}
?>
