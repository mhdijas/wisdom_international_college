<html>
<head>
<title> search data & update it </title>


</head>
<body style= "background: url(https://picsum.photos/id/1004/5616/3744) no-repeat   center center #505050">
<link rel = "stylesheet" href = "update.css">
<div  class="update" style= "background: url(https://picsum.photos/id/1004/5616/3744) no-repeat #505050;box-shadow: 0px 30px 60px -5px #000; height:260px; width:390px;margin-left:-200px;margin-top:-80px">

<center>
<span class="active" style="color:white;font-family: 'Montserrat', sans-serif"> You Can Search Your Datas Here </span>
<class = "update">
<form action="" method="POST" >
<input type="text" class="text" name="index_no" placeholder="Enter index no for search"/>

<input type="submit" style="width: 50%" name="search" value="search data" class="signin"/> <br> <br>
<a style="color:white;background-color: #ff6a06;width: 70%; padding: 12px 42px;border-radius: 20px;font-family: 'Montserrat', sans-serif;font-size: 13px" href="invoice.php">CREATE INVOICE</a>
</form>
</center>
</div>
<html>
<head>
<title> search data & update it </title>



<?php

$connection= mysqli_connect("localhost","root","");
$db = mysqli_select_db($connection,'project');
if(isset($_POST['search']))
{
$index_no = $_POST['index_no'];
$query= "SELECT * FROM fees where index_no = '$index_no' ";
$query_run = mysqli_query($connection,$query);
while($row = mysqli_fetch_array($query_run))
{
?>
<html>
<body>
<link rel = "stylesheet" href = "update.css">
<form action="" method= "POST">
<input type= "hidden" name= "index_no" value="<?php echo $row['index_no']?>"/><br> <br> <br> <br> <br> <br> <br> <br>
 
<div style= "background: url(https://picsum.photos/id/1004/5616/3744) no-repeat   center center #505050; width:350px; height:500px; box-shadow:0px 30px 60px -5px #000;height:1150px; width:500px;margin-left:60px;margin-top:-100px">

<div style="margin-left:60px">
<br><br><br>
<span1 style="margin-top:-10px;color:white; font-family: 'Montserrat', sans-serif; font-size:12px; opacity:0.4;">JANUARY</span1>
<input type= "text" style="width:42%;" class="text" name= "january" value="<?php echo $row['january']?>"/><br>


<div style="margin-left:200px;margin-top:-86px;" >
<span1 style="margin-top:-2px;color:white; font-family: 'Montserrat', sans-serif; font-size:12px; opacity:0.4;;">DATE</span1>
<input style="margin-top:14px; width:75%;" type= "text" class="text" name= "date1" value="<?php echo $row['date1']?>"/><br>
</div>

<span1 style="margin-top:10px;color:white; font-family: 'Montserrat', sans-serif; font-size:12px; opacity:0.4;">FEBRUARY</span1>
<input  style="width:40%;margin-top:10px;" type= "text" class="text" name= "february" value="<?php echo $row['february']?>"/><br>

<div style="margin-left:200px;margin-top:-86px;" >
<span1 style="color:white; font-family: 'Montserrat', sans-serif; font-size:12px; opacity:0.4;">DATE</span1>
<input style="width:75%;"  "type= "text" class="text" name= "date2" value="<?php echo $row['date2']?>"/><br>
</div>
<span1 style="margin-top:10px;color:white; font-family: 'Montserrat', sans-serif; font-size:12px; opacity:0.4;">MARCH</span1>
<input style="width:40%;margin-top:10px;" type= "text" class="text" name= "march" value="<?php echo $row['march']?>"/><br>

<div style="margin-left:200px;margin-top:-86px;" >
<span1 style="color:white; font-family: 'Montserrat', sans-serif; font-size:12px; opacity:0.4;">DATE</span1>
<input style="width:75%;"  type= "text" class="text" name= "date3" value="<?php echo $row['date3']?>"/><br>
</div>

<span1 style="margin-top:10px;color:white; font-family: 'Montserrat', sans-serif; font-size:12px; opacity:0.4;">APRIL</span1>
<input style="margin-top:10px;width:40%;"  type= "text" class="text" name= "april" value="<?php echo $row['april']?>"/><br>

<div style="margin-left:200px;margin-top:-86px;" >
<span1 style="color:white; font-family: 'Montserrat', sans-serif; font-size:12px; opacity:0.4;">DATE</span1>
<input style="width:75%;"  type= "text" class="text" name= "date4" value="<?php echo $row['date4']?>"/><br>
</div>

<span1 style="margin-top:10px;color:white; font-family: 'Montserrat', sans-serif; font-size:12px; opacity:0.4;">MAY</span1>
<input style="margin-top:10px;width:40%;"  type= "text" class="text" name= "may" value="<?php echo $row['may']?>"/><br>

<div style="margin-left:200px;margin-top:-86px;" >
<span1 style="color:white; font-family: 'Montserrat', sans-serif; font-size:12px; opacity:0.4;">DATE</span1>
<input style="width:75%;"  type= "text" class="text" name= "date5" value="<?php echo $row['date5']?>"/><br>
</div>

<span1 style="margin-top:10px;color:white; font-family: 'Montserrat', sans-serif; font-size:12px; opacity:0.4;">JUNE</span1>
<input style="margin-top:10px;width:40%;"  type= "text" class="text" name= "june" value="<?php echo $row['june']?>"/><br>

<div style="margin-left:200px;margin-top:-86px;" >
<span1 style="color:white; font-family: 'Montserrat', sans-serif; font-size:12px; opacity:0.4;">DATE</span1>
<input style="width:75%;"  type= "text" class="text" name= "date6" value="<?php echo $row['date6']?>"/><br>
</div>



<span1 style="margin-top:10px;color:white; font-family: 'Montserrat', sans-serif; font-size:12px; opacity:0.4;">JULY</span1>
<input style="margin-top:10px;width:40%;"  type= "text" class="text" name= "july" value="<?php echo $row['july']?>"/><br>

<div style="margin-left:200px;margin-top:-86px;" >
<span1 style="color:white; font-family: 'Montserrat', sans-serif; font-size:12px; opacity:0.4;">DATE</span1>
<input style="width:75%;"  type= "text" class="text" name= "date7" value="<?php echo $row['date7']?>"/><br>
</div>

<span1 style="margin-top:10px;color:white; font-family: 'Montserrat', sans-serif; font-size:12px; opacity:0.4;">AUGUST</span1>
<input style="margin-top:10px;width:40%;"  type= "text" class="text" name= "august" value="<?php echo $row['august']?>"/><br>

<div style="margin-left:200px;margin-top:-86px;" >
<span1 style="color:white; font-family: 'Montserrat', sans-serif; font-size:12px; opacity:0.4;">DATE</span1>
<input style="width:75%;"  type= "text" class="text" name= "date8" value="<?php echo $row['date8']?>"/><br>
</div>

<span1 style="margin-top:10px;color:white; font-family: 'Montserrat', sans-serif; font-size:12px; opacity:0.4;">SEPTEMBER</span1>
<input style="margin-top:10px;width:40%;"  type= "text" class="text" name= "september" value="<?php echo $row['september']?>"/><br>

<div style="margin-left:200px;margin-top:-86px;" >
<span1 style="color:white; font-family: 'Montserrat', sans-serif; font-size:12px; opacity:0.4;">DATE</span1>
<input style="width:75%;"  type= "text" class="text" name= "date9" value="<?php echo $row['date9']?>"/><br>
</div>

<span1 style="margin-top:10px;color:white; font-family: 'Montserrat', sans-serif; font-size:12px; opacity:0.4;">OCTOBER</span1>
<input style="margin-top:10px;width:40%;"  type= "text" class="text" name= "october" value="<?php echo $row['october']?>"/><br>

<div style="margin-left:200px;margin-top:-86px;" >
<span1 style="color:white; font-family: 'Montserrat', sans-serif; font-size:12px; opacity:0.4;">DATE</span1>
<input style="width:75%;"  type= "text" class="text" name= "date10" value="<?php echo $row['date10']?>"/><br>
</div>

<span1 style="margin-top:10px;color:white; font-family: 'Montserrat', sans-serif; font-size:12px; opacity:0.4;">NOVEMBER</span1>
<input style="margin-top:10px;width:40%;"  type= "text" class="text" name= "november" value="<?php echo $row['november']?>"/><br>

<div style="margin-left:200px;margin-top:-86px;" >
<span1 style="color:white; font-family: 'Montserrat', sans-serif; font-size:12px; opacity:0.4;">DATE</span1>
<input style="width:75%;"  type= "text" class="text" name= "date11" value="<?php echo $row['date11']?>"/><br>
</div>

<span1 style="margin-top:10px;color:white; font-family: 'Montserrat', sans-serif; font-size:12px; opacity:0.4;">DECEMBER</span1>
<input style="margin-top:10px;width:40%;"  type= "text" class="text" name= "december" value="<?php echo $row['december']?>"/><br>

<div style="margin-left:200px;margin-top:-86px;" >
<span1 style="color:white; font-family: 'Montserrat', sans-serif; font-size:12px; opacity:0.4;">DATE</span1>
<input style="width:75%;"   type= "text" class="text" name= "date12" value="<?php echo $row['date12']?>"/><br>
</div>
</div>
<input style="margin-left:170px;width: 30%;" type="submit" name="update" value="update data" class="signin" />
</form>
</body>
<html>

<?php
}
}


?>

</body>
</html>

<?php
$connection= mysqli_connect("localhost","root","");
$db = mysqli_select_db($connection,'project');
if(isset($_POST['update']))
{
$january = $_POST['january'];
$date1 = $_POST['date1'];
$february = $_POST['february'];
$date2 = $_POST['date2'];
$march = $_POST['march'];
$date3 = $_POST['date3'];
$april = $_POST['april'];
$date4 = $_POST['date4'];
$may = $_POST['may'];
$date5 = $_POST['date5'];
$june = $_POST['june'];
$date6 = $_POST['date6'];
$july = $_POST['july'];
$date7 = $_POST['date7'];
$august = $_POST['august'];
$date8 = $_POST['date8'];
$september = $_POST['september'];
$date9 = $_POST['date9'];
$october = $_POST['october'];
$date10 = $_POST['date10'];
$november = $_POST['november'];
$date11 = $_POST['date11'];
$december = $_POST['december'];
$date12 = $_POST['date12'];

$query = "UPDATE `fees` SET january='$_POST[january]',date1='$_POST[date1]',february='$_POST[february]',date2='$_POST[date2]',march='$_POST[march]',date3='$_POST[date3]',april='$_POST[april]',date4='$_POST[date4]',may='$_POST[may]',date5='$_POST[date5]',june='$_POST[june]',date6='$_POST[date6]',july='$_POST[july]',date7='$_POST[date7]',august='$_POST[august]',date8='$_POST[date8]',september='$_POST[september]',date9='$_POST[date9]',october='$_POST[october]',date10='$_POST[date10]',november='$_POST[november]',date11='$_POST[date11]',december='$_POST[december]',date12='$_POST[date12]' where index_no= '$_POST[index_no]'";
$query_run = mysqli_query($connection,$query);
if($query_run)
{
echo '<script> alert ("data updated") </script>';
}
else
{
echo '<script> alert ("data not updated") </script>';
}

}
?>

<html>
<head>
<title> FEES AMOUNT OF ALL GRADES </title>
</head>
<body>
<link rel = "stylesheet" href = "update.css">
<div  class="update" style= "background: url(https://picsum.photos/id/1004/5616/3744) no-repeat #505050;box-shadow: 0px 30px 60px -5px #000; height:255px; width:390px;margin-left:300px;margin-top:-1545px">
<span class="active" style="color:white;font-family: 'Montserrat', sans-serif;text-align:center"> FEES AMOUNT OF ALL GRADES  </span>
<class = "update">
<center>
<table border="1" style="margin-top:20px;padding:10px;border-color:white;background-color:rgba(255, 255, 255, 0.1);color:white;text-align:center">
<tr>

<th style="color:white;font-size:15px">GRADE</th>
<th style="color:white;font-size:15px">FEES AMOUNT</th>
<th style="color:white;font-size:15px">GRADE</th>
<th style="color:white;font-size:15px">FEES AMOUNT</th>
</tr>
<tr>
	<td>L/N</td>
	<td>2300</td>
	<td>6</td>
	<td>3100</td>
</tr>

<tr>
	<td>U/N</td>
	<td>2400</td>
	<td>7</td>
	<td>3300</td>
</tr>

<tr>
	<td>1</td>
	<td>2500</td>
	<td>8</td>
	<td>3500</td>
</tr>

<tr>
	<td>2</td>
	<td>2600</td>
	<td>9</td>
	<td>3700</td>
</tr>

<tr>
	<td>3</td>
	<td>2700</td>
	<td>10</td>
	<td>4000</td>
</tr>

<tr>
	<td>4</td>
	<td>2800</td>
	<td>11</td>
	<td>4300</td>
</tr>

<tr>
	<td>5</td>
	<td>3000</td>
	<td>12</td>
	<td>4500</td>
</tr>
</center>
</table>


</div>

