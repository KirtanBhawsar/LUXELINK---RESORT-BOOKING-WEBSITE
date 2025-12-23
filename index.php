<?php require 'democonnection.php';
if(isset($_POST["submit"])){
$name=$_POST["name"];
if($_FILES["image"]["error"]==4){
    echo 
    "<script>alert('Image Does NOT Exist');</script>";
  }
  else{
    $fileName=$_FILES["image"]["name"];
    $fileName=$_FILES["image"]["size"];
    $tmpName=$_FILES["image"]["tmp_name"];
$validImageExtension=['jpg','jpeg','png'];
$imageExtension=explode('.',$filename);
$imageExtension=strtolower(end($imageExtension));
if(!in_array($imageExtension,$validImageExtension)){
       echo 
       "<srcipt>alert('Invalid Image Extension');</script>";
   }
else if($filesize >1000000){
  echo 
  "<script>alert('Image Size Is too Large');</script>;
}
else{
  $newImageName=uniqid();
  $newImageName .='.'.$imageExtension;
 move_uploaded_file($tmpName,'img/'.$newImageName);
$query="INSERT INTO tb_upload VALUES('','$name','$newImageName')";
mysqli_query($conn,$query);
echo 
"<script>
  alert('Successfully Added');
</script>";
  }
}
}
?>
<!DOCTYPE html>
<html>
<head>
 <title>HOTEL BOOKING SYSTEM</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<style>
</style>
<body>
<form action="#"method="POST"autocomplete="off"enctype="multipart/form-data">
<label for="name">Name:</label>
<input type="text"name="name"required><br><br>
<label for="">image:</label>
<input type="file"name="image"required accept=".jpg,.jpeg,.png"><br><br>
<button type="file"name="submit">submit</button>

</form>
</body>
</html>