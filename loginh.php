<?php 
session_start(); 
$conn=mysqli_connect("localhost","root","","project"); 
$msg=""; 
if (isset($_POST['submit'])) { 
//echo "<pre>"; 
//print_r($_POST); 
$index_no=mysqli_real_escape_string($conn,$_POST['index_no']); 
$password=mysqli_real_escape_string($conn,$_POST['password']); 
$sql=mysqli_query($conn,"select * from student where index_no='$index_no' && password='$password'"); 
$num=mysqli_num_rows($sql); 
if ($num>0) { 
//echo "found"; 
$row=mysqli_fetch_assoc($sql); $_SESSION['index_no']=$row['index_no'];  
$_SESSION['lastname']=$row['lastname']; 
header("location:index.php"); 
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
                <li style="margin-top:-100px;"><a href="stafflogin1.php"> Staff <br>Login</a></li>
                <li style="margin-top:-100px;"><a href="register.html">Register</a></li>
	
	  </ul>
	</nav>
<br><br>

 
<div style="margin-left:380px;margin-top:80px;width:390px;" class="login2">
<h2 class="active"> sign in </h2>
<form method="post" action="">
   
     <input type="text" class="text" name="index_no">
     <span>Student ID</span>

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

    <a href="register.html">Create New Account</a>
  </form>


</div>

</html>