<?php 

if (isset($_POST['name']) && isset($_POST['message'])) {
include 'db_conn.php';

function validate($data){
       $data = trim($data);
   $data = stripslashes($data);
   $data = htmlspecialchars($data);
   return $data;
}

$index = validate($_POST['index']);
$first = validate($_POST['first']);
$last = validate($_POST['last']);
$dob = validate($_POST['dob']);
$contact = validate($_POST['contact']);
$add = validate($_POST['add']);
$grade = validate($_POST['grade']);
$password = validate($_POST['password']);

if (empty($index) || empty($first)  || empty($last) || empty($dob) || empty($contact) || empty($add)  || empty($grade) || empty($password)) {
header("Location: register.html");
}else {

$sql = "INSERT INTO student(index, first, last, dob, contact, add, grade, password) VALUES('$index', '$first', '$last', '$dob', '$contact', '$add', '$grade', '$password')";
$res = mysqli_query($conn, $sql);

if ($res) {
echo "New student enrolled successfully!";
}else {
echo "This index already enrolled!";
}
}

}else {
header("Location: register.html");
}