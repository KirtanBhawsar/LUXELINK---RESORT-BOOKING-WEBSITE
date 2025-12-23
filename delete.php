<?php include'connection.php';
$sno=$_POST['s'];
$query="Delete From stayconnected WHERE sno='$sno'";
$data=mysqli_query($conn,$query);
if($data)
{
echo "deleted";
}
else
{
echo "not deleted";
}
?>