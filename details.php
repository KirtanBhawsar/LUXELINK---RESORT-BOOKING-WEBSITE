<?php include'connection.php';
$_SESSION['fname']=$_POST['fname'];
$_SESSION['lname']=$_POST['lname'];
$_SESSION['contact']=$_POST['contact'];
$_SESSION['email']=$_POST['email'];
$_SESSION['city']=$_POST['city'];
$_SESSION['state']=$_POST['state'];
$_SESSION['pin']=$_POST['pin'];
$_SESSION['address']=$_POST['address1'];
$_SESSION['totaldays']=$_POST['stays'];
$_SESSION['adult']=$_POST['adult'];
$_SESSION['childrens']=$_POST['childrens'];
$_SESSION['checkin']=$_POST['checkin'];
$_SESSION['checkout']=$_POST['checkout'];
$_SESSION['nsr']=$_POST['noofsuperiorroom'];
$_SESSION['ngsr']=$_POST['noofgrandsuperiorroom'];
$_SESSION['ngdr']=$_POST['noofgranddeluxeroom'];
$_SESSION['ntr']=$_POST['nooftripleroom'];
$_SESSION['npr']=$_POST['noofpremiumroom'];
$_SESSION['nger']=$_POST['noofgrandexecutive'];
$_SESSION['nobsr']=$_POST['noofonebedroomsuite'];
$_SESSION['nfer']=$_POST['nooffamilyexecutive'];
$_SESSION['cardno']=$_POST['cardno'];
$_SESSION['cardname']=$_POST['cardname'];
$_SESSION['carddate']=$_POST['carddate'];
$_SESSION['time'] = date('H:i:s');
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
$_SESSION['file']='$file';
}
}
//calculation
$total_price = 0;

  if (isset($_POST['sr'])) {
    $total_price += $_POST['sr']*$_POST['noofsuperiorroom']*$_POST['stays'];
    $_SESSION["rooms"] = "Superior Room";
  }

  if (isset($_POST['gsr'])) {
    $total_price += $_POST['gsr']*$_POST['noofgrandsuperiorroom']*$_POST['stays'];
$_SESSION["rooms"] = "grand superior room";
  }

  if (isset($_POST['gdr'])) {
    $total_price += $_POST['gdr']*$_POST['noofgranddeluxeroom']*$_POST['stays'];
$_SESSION["rooms"] = "grand deluxe room";

  }
 if (isset($_POST['tr'])) {
    $total_price += $_POST['tr']*$_POST['nooftripleroom']*$_POST['stays'];
$_SESSION["rooms"] = "triple room";

  }
 if (isset($_POST['pr'])) {
    $total_price += $_POST['pr']*$_POST['noofpremiumroom']*$_POST['stays'];
$_SESSION["rooms"] = "premium room";

  }
 if (isset($_POST['ger'])) {
    $total_price += $_POST['ger']*$_POST['noofgrandexecutive']*$_POST['stays'];
$_SESSION["rooms"] = "grand executive room";

  }
 if (isset($_POST['obrsr'])) {
    $total_price += $_POST['obrsr']*$_POST['noofonebedroomsuite']*$_POST['stays'];
    $_SESSION["rooms"] = "one bedroom suite";

  }
 if (isset($_POST['fer'])) {
    $total_price += $_POST['fer']*$_POST['nooffamilyexecutive']*$_POST['stays'];
$_SESSION["rooms"] = "family executive room";

}
$_SESSION['total']=$total_price;
?>
<!DOCTYPE html>
<html>
<head>
<title>User Details</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<style>
body{
background-image:url("https://images.pexels.com/photos/258154/pexels-photo-258154.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1");
background-repeat: no-repeat;
background-size: 1600px 800px;
}
div1{
position:absolute;
margin-left:0px;
top:0px;
opacity:0.6;
}
div3{
color:white;
font-size:40px;
font-family:verdena;
position:absolute;
margin-left:650px;
top:70px;
}
div5{
color:white;
font-size:20px;
font-family:verdena;
position:absolute;
margin-left:350px;
top:200px;
}
div6{
color:white;
font-size:20px;
font-family:verdena;
position:absolute;
margin-left:680px;
top:200px;
}
div7{
color:white;
font-size:20px;
font-family:verdena;
position:absolute;
margin-left:950px;
top:200px;
}
div8{
color:white;
font-size:20px;
font-family:verdena;
position:absolute;
margin-left:350px;
top:280px;
}
div9{
color:white;
font-size:20px;
font-family:verdena;
position:absolute;
margin-left:680px;
top:280px;
}
div10{
color:white;
font-size:20px;
font-family:verdena;
position:absolute;
margin-left:950px;
top:280px;
}
div11{
color:white;
font-size:20px;
font-family:verdena;
position:absolute;
margin-left:350px;
top:360px;
}
div12{
color:white;
font-size:20px;
font-family:verdena;
position:absolute;
margin-left:680px;
top:360px;
}
div13{
color:white;
font-size:20px;
font-family:verdena;
position:absolute;
margin-left:950px;
top:360px;
}
div14{
color:white;
font-size:20px;
font-family:verdena;
position:absolute;
margin-left:350px;
top:440px;
}
div15{
color:white;
font-size:20px;
font-family:verdena;
position:absolute;
margin-left:680px;
top:440px;
}
div16{
color:white;
font-size:20px;
font-family:verdena;
position:absolute;
margin-left:950px;
top:440px;
}
div17{
color:white;
font-size:20px;
font-family:verdena;
position:absolute;
margin-left:350px;
top:520px;
}
div18{
color:white;
font-size:20px;
font-family:verdena;
position:absolute;
margin-left:680px;
top:520px;
}
div19{
color:white;
font-size:20px;
font-family:verdena;
position:absolute;
margin-left:950px;
top:520px;
}
div20{
color:white;
font-size:25px;
font-family:verdena;
position:absolute;
margin-left:350px;
top:600px;
}
div21{
color:red;
font-size:20px;
font-family:verdena;
position:absolute;
margin-left:0px;
top:660px;
}
.button1{
  background-color: #4CAF50; /* Green */
  border:white;
  color: white;
  padding: 10px 25px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
font-family:"lucida handwriting",cursive;
  font-size: 20px;
  margin: 4px 2px;
  cursor: pointer;
}
.button2{
  background-color:black; 
  color: black; 
  border: 3px solid white;
   padding: 10px 25px;
   color: white;
position:absolute;
margin-left:680px;
top:720px;
}
</style>
<body>
<div1><img src="https://w0.peakpx.com/wallpaper/196/143/HD-wallpaper-black-dark-plain-solid-thumbnail.jpg"width="1520"height="800"></img></div1>
<div3><p><b>Your Reservation</b></p></div3>
<!----------------------------------------------------------------Details----------------------------------------------------->
<div5><p><b>First Name :<?php echo $_POST["fname"];?></b></p></div5>
<div6><p><b>Last Name :<?php echo $_POST["lname"];?></b></p></div6>
<div7><p><b>Email Id :<b><?php echo $_POST["email"];?></b></p></div7>
<div8><p><b>Contact :<?php echo $_POST["contact"];?></b></p></div8>
<div9><p><b>City :<?php echo $_POST["city"];?></b></p></div9>
<div10><p><b>Address :<?php echo $_POST["address1"];?></b></p></div10>
<div11><p><b>Adult :<?php echo $_POST["adult"];?></b></p></div11>
<div12><p><b>Childrens :<?php echo $_POST["childrens"];?></b></p></div12>
<div13><p><b>Status :  Pending</b></p></div13>
<div14><p>Check-in Date :<?php echo $_POST["checkin"];?></p></div14>
<div15><p>Check-out Date  :<?php echo $_POST["checkout"];?> </p></div15>
<div16><p>Room Type  : <?php echo  $_SESSION["rooms"];?></p></div16>
<div17><p>Time of Booking  :<?php echo  $_SESSION['time'];?> </p></div17>
<div18><p>Stays Days :<?php echo $_SESSION['totaldays'];?></p></div18>
<div19><p>Card Holder Name :<?php echo $_POST["cardname"];?></p></div19>
<div20><p><strong>Total Amount to be Paid :INR <?php echo $_SESSION['total'];?></strong></p></div20>
<!----------------------------------------------------------------booking page redirect------------------------------------------>
<div21><marquee direction="left"><p><b><strong>Note:</strong> If  You  Cancel Reservation Within 24 Hours No amount will be deducted at the time of refund Otherwise <b>25%</b> of  Amount will be deducted.</b></p></marquee></div21>
echo "<script>alert('Your Details Successfully Saved,Please Make Payment');</script>";
<form action="razorpay.php"autocomplete="off"method="POST">
<button class="button1 button2"type="submit" name="confirm"><i>Pay with Razorpay</i></button>
</form>


</body>
</html>