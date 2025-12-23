<?php
include 'democonnection.php'; 
if(isset($_POST['submit'])){
 $name=$_POST["name"];
$file=$_FILES['image']['name'];
$allowed_extension=array('png','jpg','jpeg');
$filename=$_FILES['image']['name'];
$file_extension=pathinfo($filename,PATHINFO_EXTENSION);
if(!in_array($file_extension,$allowed_extension)){
    echo "You are allowed with only jpg,jpeg and png";
}
else{
    if(file_exists("fetchimage/".$_FILES['image']['name'])){
        $filename=$_FILES['image']['name'];
        echo "imager already exist".$filename;
}
    else{
$query="INSERT INTO tb_upload(name,image) VALUES('$name','$file')";
$res=mysqli_query($conn,$query);
if($res){
move_uploaded_file($_FILES['image']['tmp_name'],"./fetchimage/$file");
echo "uploaded";
}
else
{
echo "failed";
}
}
}
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>
    <title>Document</title>
</head>
<body>
<form action="#"method="POST"autocomplete="off"enctype="multipart/form-data">
<label for="name">Name:</label>
<input type="text"name="name"required><br><br>
<label for="image">image:</label>
<input type="file"name="image"required accept=".jpg,.jpeg,.png"><br><br>
<button type="file"name="submit">submit</button>

</form>
</body>
</html>