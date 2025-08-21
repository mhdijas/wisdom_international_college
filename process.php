<?php include_once 'database.php'; 
if(isset($_POST['save'])) 
{ $index_no = $_POST['index_no']; 
$first_name = $_POST['first_name']; 
$last_name = $_POST['last_name']; 
$dob = $_POST['dob'];
$contact = $_POST['contact']; 
$address = $_POST['address']; 
$level = $_POST['level']; 
$password = $_POST['password']; 
$sql = "INSERT INTO student (index_no,first_name,last_name,dob,contact,address,level,password) VALUES ('$index_no','$first_name','$last_name','$dob',$contact,'$address','$level','$password')"; 
if (mysqli_query($conn, $sql)) { echo "New record created successfully !"; } else { echo "Error: " . $sql . "
" . mysqli_error($conn); } mysqli_close($conn); } ?>