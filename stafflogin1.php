<?php 
session_start(); 
$conn=mysqli_connect("localhost","root","","project"); 
$msg=""; 
if (isset($_POST['submit'])) { 
//echo "<pre>"; 
//print_r($_POST); 
$staff_id=mysqli_real_escape_string($conn,$_POST['staff_id']); 
$password=mysqli_real_escape_string($conn,$_POST['password']); 
$sql=mysqli_query($conn,"select * from staff where staff_id='$staff_id' && password='$password'"); 
$num=mysqli_num_rows($sql); 
if ($num>0) { 
//echo "found"; 
$row=mysqli_fetch_assoc($sql); 
$_SESSION['staff_id']=$row['staff_id'];  
$_SESSION['name']=$row['name']; 
header("location:staffindex1.php"); 
}else{ 
$msg="Please Enter Valid details !"; 
} 
} 
?> <!Doctype html>
<html>
<title> Login page </title>
<link href='https://fonts.googleapis.com/css?family=Montserrat' rel='stylesheet' type='text/css'>
<link rel = "stylesheet" href = "student.css">
<link rel="stylesheet" href="style-3.css">
<nav class="style-3">
	  <ul class="menu-3">
		<li style="margin-top:-100px;"><a href="index.html">Home</a></li>
		<li style="margin-top:-100px;"><a href="contact.html">Contact</a></li>
                <li style="margin-top:-100px;"><a href="about.html">about</a></li>
                <li style="margin-top:-100px;"><a href="loginh.php"> Student Login</a></li>
                <li style="margin-top:-100px;"><a href="stafflogin1.php"> Staff <br> Login</a></li>    
                <li style="margin-top:-100px;"><a href="register.html">Register</a></li>
	
	  </ul>
	</nav>
<br><br>


<div style="margin-left:350px;margin-top:85px;"class="login1">
<h2 class="active"> sign in </h2>
<form method="post" action="">
   
     <input type="text" class="text" name="staff_id">
     <span>STAFF ID</span>

    <br>
    
    <br>

    <input type="password" class="text" name="password">
    <span>password</span>
    <br>

  
    
    



<button class="signin" input type="submit" name="submit"  class="text">

      Sign In
    
 
 </button>

    <hr>
<class="error"> 
<?php echo $msg ?>

    
  </form>


</div>
</html>