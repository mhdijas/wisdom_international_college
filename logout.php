<?php 
session_start(); 
$conn=mysqli_connect("localhost","root","","project"); 
$msg=""; if (isset($_POST['submit'])) { 
//echo "<pre>"; 
//print_r($_POST); 
$index_no=mysqli_real_escape_string($conn,$_POST['index_no']); 
$password=mysqli_real_escape_string($conn,$_POST['password']); 
$sql=mysqli_query($conn,"select * from student where username='$index_no' && password='$password'"); 
$num=mysqli_num_rows($sql); 
if ($num>0) { 
//echo "found"; 
$row=mysqli_fetch_assoc($sql); 
$_SESSION['USER_ID']=$row['index_no']; 
$_SESSION['USER_NAME']=$row['lastname']; 
header("location:index.php"); 
}else{ 
$msg="Please Enter Valid details !"; 
} 
}
?>