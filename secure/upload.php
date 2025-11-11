<form method="POST" enctype="multipart/form-data">
  <input type="file" name="file">
  <button name="upload">Upload</button>
</form>
<?php
if(isset($_POST['upload'])){
  $allowed = ['jpg','png','pdf'];
  $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
  if(in_array($ext, $allowed)){
    $newName = uniqid().".".$ext;
    move_uploaded_file($_FILES['file']['tmp_name'], "uploads/".$newName);
    echo "File aman diupload!";
  } else {
    echo "Tipe file tidak diizinkan!";
  }
}
?>
