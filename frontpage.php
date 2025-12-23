<?php include 'connection.php';?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<style>
body {
  background-image: url("https://wallpapercave.com/wp/wp3783004.jpg");
background-repeat: no-repeat;
 background-size: 1525px 740px;
}
div1{
margin-left:0px;
position:absolute;
top:0px;
opacity:0.5;
}
div2{
color:white;
font-size:30px;
font-family:"lucida handwriting",cursive;
position:absolute;
margin-left:580px;
top:70px;
}
div3{
color:white;
font-size:20px;
font-family:verdena;
position:absolute;
margin-left:300px;
top:250px;
}
.button1{
  background-color: #4CAF50; /* Green */
  border:white;
  color: white;
  padding: 15px 32px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 20px;
  margin: 4px 2px;
  cursor: pointer;
}
.button2{
  background-color:black; 
  color: black; 
  border: 3px solid white;
   padding: 15px 32px;
   color: white;
position:absolute;
margin-left:680px;
top:500px;
}
@media screen and (max-width: 480px) {
  body{
   background-size: 380px 600px;
  }
.img{
   height:600px;
width:380px;
  }
.text {
  font-size:20px;
margin-left:60px;
text-align:center;
  }
.text1 {
  font-size:14px;
top:200px;
margin-left:5px;
margin-right:15px;
text-align:center;
  }
#btn {
  font-size:15px;
margin-left:110px;
top:450px;
text-align:center;
  }
}

</style>
</head>
<body>
<div1><img src="https://w0.peakpx.com/wallpaper/196/143/HD-wallpaper-black-dark-plain-solid-thumbnail.jpg"width="1525"height="740"class="img"></img></div1>
<?php
$query="SELECT * FROM websitesettings";
$result=mysqli_query($conn,$query);
?>
<?php
    if(mysqli_num_rows($result)>0){
        foreach($result as $row){
            ?>
<div2 class="text"><p>Welcome to <?php echo $row["websitename"];?></p></div2>
<div3 class="text1"><p>Amongst the bustle of India’s capital is a new luxury hotel symbolizing the spirit of voyagers from centuries past.<br> That place is <?php echo $row["websitename"];?>, the latest 5-star hotel on Sukhumvit Soi 24, one of India’s most desired locales known for its<br> famous shopping venues and an exciting variety of dining and entertainment options.

Brimming with sophistication<br> and first-class service, <?php echo $row["websitename"];?> features 279 elegant guest rooms with a nod to the classic luxury of the Orient.</p></div3>
<a href="http://localhost:8080/tutor/home.php"><button class="button1 button2" id="btn"><b><i>Explore Now!</i></b></button></a>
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
</body>
</html>
