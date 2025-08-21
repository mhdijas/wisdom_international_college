<?php 
session_start(); 
$conn=mysqli_connect("localhost","root","","project"); 
$msg=""; if (isset($_POST['submit'])) { 
//echo "<pre>"; 
//print_r($_POST); 
$index_no=mysqli_real_escape_string($conn,$_POST['staff_id']); 
$password=mysqli_real_escape_string($conn,$_POST['password']); 
$sql=mysqli_query($conn,"select * from staff where username='$staff_id' && password='$password'"); 
$num=mysqli_num_rows($sql); 
if ($num>0) { 
//echo "found"; 
$row=mysqli_fetch_assoc($sql); 
$_SESSION['USER_ID']=$row['staff_id']; 
$_SESSION['USER_NAME']=$row['name']; 
header("location:staffindex1.php"); 
}else{ 
$msg="Please Enter Valid details !"; 
} 
}
?>