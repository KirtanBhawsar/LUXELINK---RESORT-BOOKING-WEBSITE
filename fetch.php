<?php 
include 'democonnection.php';

?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<?php
$query="SELECT * FROM tb_upload";
$result=mysqli_query($conn,$query);
?>
<table class="table">
  <thead>
    <tr>
      <th scope="col">ID</th>
      <th scope="col">IMAGE</th>
      <th scope="col">UPDATE</th>
      <th scope="col">DELETE</th>
    </tr>
  </thead>
  <tbody>
    <?php
    if(mysqli_num_rows($result)>0){
        foreach($result as $row){
            ?>
        <tr>
        <td>
            <img src="<?php echo"fetchimage/".$row['image'];?>" width="100px"height="100px" alt="image">
        </td>
        <td><a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-success">EDIT</a></td>
        <td><a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">DELETE</a></td>

      </tr>
      <?php
        }
    }else
    {
  ?>
    <tr>
        <td>NO Data Available</td>
    </tr>
<?php
    }

   ?>
   
  </tbody>
</table>