<?php 
session_start(); 
$conn=mysqli_connect("localhost","root","","project"); 
if (!isset($_SESSION['staff_id'])) { 
header("location:stafflogin1.php"); 
die();}
 ?> 
 
<!DOCTYPE html> 
<html> 
<head> 
<meta charset="utf-8"> 
<meta name="viewport" content="width=device-width, initial-scale=1"> 
<title>Dashboard</title> 
<style> 
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;700&display=swap'); 
body{ 
display: flex; 
justify-content: space-around; 
font-family: 'Poppins', sans-serif; 
} 
</style> 
</head> 
<body> 


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff login</title>
    <link href="studentwel.css" rel="stylesheet">

</head>
<body>

   <br>

    <div style="margin-top:100px; margin-left:-350px;" class="container">
<h1 style="font-size:40px;margin-left:170px;margin-top:-40px;">WELCOME <?php echo $_SESSION['staff_id'] ?></h1><br>
        

              
                        <h4 style="font-size:25px;margin-left:170px;margin-top:-50px;color:#ff6a06;">STUDENT DETAILS ARE</h4>
                  

                    <div style="margin-left:100px;margin-top:250px;"class="card-body">

                        <form "action="" method="GET">
                            <div  class="row" style= "background: url(https://picsum.photos/id/1004/5616/3744) no-repeat   center center #505050;box-shadow: 0px 30px 60px -5px #000; height:300px; width:500px;">
                                <h5 style="color:white;font-size:20px;margin-top:-200px; padding-top: 10px; padding-left: 150px;padding-top: 60px;"> Enter The Index No:</h5>
                                <div style="margin-top: 20px;">
                                    <input type="text" name="index_no" value="<?php if(isset($_GET['index_no'])){echo $_GET['index_no'];} ?>" class="text" >
                                </div>

                     <button class="search" input type="submit" name="save" value="Search">    
                      search
                      </button>

                                   
                            </div>
                        </form>

                        <div class="row" style= "background: url(https://picsum.photos/id/1004/5616/3744) no-repeat   center center #505050; width:350px; height:500px; box-shadow:0px 30px 60px -5px #000;height:600px; width:500px;">
                            <div>
                                <hr>
                                <?php 
                                    $con = mysqli_connect("localhost","root","","project");

                                    if(isset($_GET['index_no']))
                                    {
                                        $index_no = $_GET['index_no'];

                                        $query = "SELECT * FROM student WHERE index_no='$index_no' ";
                                        $query_run = mysqli_query($con, $query);

                                        if(mysqli_num_rows($query_run) > 0)
                                        {
                                            foreach($query_run as $row)
                                            {
                                                ?>
                                                <div class="form-group mb-3">
							<br>
							<br>
							<br>
                                                    <label style="padding-left:50px;">FIRST NAME</label> 
							<br>
							
                                                    <input type="text" value="<?= $row['first_name']; ?>" class="text">
							<br>
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label for="" style="padding-left:50px;">LAST NAME</label>
							<br>
                                                    <input type="text" value="<?= $row['last_name']; ?>" class="text">
							<br>                                                
							</div>
                                                <div class="form-group mb-3">
                                                    <label for="" style="padding-left:50px;">DATE OF BIRTH</label>
							<br>
                                                    <input type="text" value="<?= $row['dob']; ?>" class="text">
							<br>
                                                </div>
						<div class="form-group mb-3">
                                                    <label for="" style="padding-left:50px;">CONTACT</label>
							<br>
                                                    <input type="text" value="<?= $row['contact']; ?>" class="text">
							<br>
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label for="" style="padding-left:50px;">LEVEL</label>
							<br>
                                                    <input type="text" value="<?= $row['level']; ?>" class="text">
							<br>
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label for="" style="padding-left:50px;">ADDRESS</label>
							<br>
                                                    <input type="text" value="<?= $row['address']; ?>" class="text">
							<br>
                                                </div>
						<?php
                                            }
                                        }
                                        else
                                        {
                                            echo "No Record Found";
                                        }
                                    }
                                  
                                ?>

                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

<div class="row">
<h2 class="logout" style="margin-left:200px;" ><a href="stafflogin1.php" style="color: white;text-size=15px;">Logout</a></h2> 



 <div  style= "background: url(https://picsum.photos/id/1004/5616/3744) no-repeat   center center #505050;box-shadow: 0px 30px 60px -5px #000; height:1150px; width:500px;margin-left:-180px;margin-top:100px;margin-right:60px;">                          

                                <hr>
                                <?php
                                    $con = mysqli_connect("localhost","root","","project");

                                    if(isset($_GET['index_no']))
                                    {
                                        $index_no = $_GET['index_no'];

                                        $query = "SELECT * FROM fees WHERE index_no='$index_no' ";
                                        $query_run = mysqli_query($con, $query);

                                        if(mysqli_num_rows($query_run) > 0)
                                        {
                                            foreach($query_run as $row)
                                            {
                                                ?>

                                                <div style="margin-top:60px;margin-left:100px;">
                                                    <label <span style="margin-left:-20px;opacity: 0.4; ">JANUARY</label>
                                                    <input style="width:28%;margin-left:-20px;"type="text" value="<?= $row['january']; ?>" class="text">
                                                  </div>

                                                <div style="margin-top:-68px;">
                                                    <label style="margin-left:260px;margin-top:-60px;opacity: 0.4;" >PAID DATE</label>
                                                    <input style="width:22%;margin-left:260px;" type="text" value="<?= $row['date1']; ?>" class="text">
                                                </div>

                                                    <div  style="margin-top:15px;margin-left:100px;">
                                                    <label <span style="margin-left:-20px;opacity: 0.4; " >FEBRUARY</label>
                                                    <input style="width:28%;margin-left:-20px;" type="text" value="<?= $row['february']; ?>" class="text">
                                                </div>

                                                <div style="margin-top:-68px;">
                                                    <label style="margin-left:260px;opacity: 0.4;" >PAID DATE</label>
                                                    <input style="width:22%;margin-left:260px;" type="text" value="<?= $row['date2']; ?>" class="text">
                                                </div>

                                                <div style="margin-top:15px;margin-left:100px;">
                                                    <label <span style="margin-left:-20px;opacity: 0.4; " >MARCH</label>
                                                    <input style="width:28%;margin-left:-20px;" type="text" value="<?= $row['march']; ?>" class="text">
                                                </div>
                                                <div style="margin-top:-68px;">
                                                    <label style="margin-left:260px;opacity: 0.4;" >PAID DATE</label>
                                                    <input style="width:22%;margin-left:260px;" type="text" value="<?= $row['date3']; ?>" class="text">
                                                </div>

                                                    <div style="margin-top:15px;margin-left:100px;" >
                                                    <label <span style="margin-left:-20px;opacity: 0.4; ">APRIL</label>
                                                    <input style="width:28%;margin-left:-20px;" type="text" value="<?= $row['april']; ?>" class="text">
                                                </div>
                                                <div style="margin-top:-68px;">
                                                    <label style="margin-left:260px;opacity: 0.4;">PAID DATE</label>
                                                    <input style="width:22%;margin-left:260px;" type="text" value="<?= $row['date4']; ?>" class="text">
                                                </div>
                                                <div style="margin-top:15px;margin-left:100px;"  >
                                                    <label <span style="margin-left:-20px;opacity: 0.4; ">MAY</label>
                                                    <input style="width:28%;margin-left:-20px;" type="text" value="<?= $row['may']; ?>" class="text">
                                                </div>
                                                <div style="margin-top:-68px;">
                                                    <label style="margin-left:260px;opacity: 0.4;">PAID DATE</label>
                                                    <input style="width:22%;margin-left:260px;" type="text" value="<?= $row['date5']; ?>" class="text">
                                                </div>
                                                    <div style="margin-top:15px;margin-left:100px;" >
                                                    <label <span style="margin-left:-20px;opacity: 0.4; ">JUNE</label>
                                                    <input style="width:28%;margin-left:-20px;" type="text" value="<?= $row['june']; ?>" class="text">
                                                </div>
                                                <div style="margin-top:-68px;">
                                                    <label style="margin-left:260px;opacity: 0.4;">PAID DATE</label>
                                                    <input style="width:22%;margin-left:260px;" type="text" value="<?= $row['date6']; ?>" class="text">
                                                </div>
                                                <div style="margin-top:15px;margin-left:100px;" >
                                                    <label <span style="margin-left:-20px;opacity: 0.4; ">JULY</label>
                                                    <input style="width:28%;margin-left:-20px;" type="text" value="<?= $row['july']; ?>" class="text">
                                                </div>
                                                <div style="margin-top:-68px;">
                                                    <label style="margin-left:260px;opacity: 0.4;">PAID DATE</label>
                                                    <input style="width:22%;margin-left:260px;" type="text" value="<?= $row['date7']; ?>" class="text">
                                                </div>
                                                    <div style="margin-top:15px;margin-left:100px;" >
                                                    <label <span style="margin-left:-20px;opacity: 0.4; ">AUGUST</label>
                                                    <input style="width:28%;margin-left:-20px;" type="text" value="<?= $row['august']; ?>" class="text">
                                                </div>
                                                <div style="margin-top:-68px;">
                                                    <label style="margin-left:260px;opacity: 0.4;">PAID DATE</label>
                                                    <input style="width:22%;margin-left:260px;" type="text" value="<?= $row['date8']; ?>" class="text">
                                                </div>
                                                <div style="margin-top:15px;margin-left:100px;" >
                                                    <label <span style="margin-left:-20px;opacity: 0.4; ">SEPTEMBER</label>
                                                    <input style="width:28%;margin-left:-20px;" type="text" value="<?= $row['september']; ?>" class="text">
                                                </div>
                                                <div style="margin-top:-68px;">
                                                    <label style="margin-left:260px;opacity: 0.4;">PAID DATE</label>
                                                    <input style="width:22%;margin-left:260px;" type="text" value="<?= $row['date9']; ?>" class="text">
                                                </div>
                                                    <div style="margin-top:15px;margin-left:100px;" >
                                                    <label <span style="margin-left:-20px;opacity: 0.4; ">OCTOBER</label>
                                                    <input style="width:28%;margin-left:-20px;" type="text" value="<?= $row['october']; ?>" class="text">
                                                </div>
                                                <div style="margin-top:-68px;">
                                                    <label style="margin-left:260px;opacity: 0.4;">PAID DATE</label>
                                                    <input style="width:22%;margin-left:260px;" type="text" value="<?= $row['date10']; ?>" class="text">
                                                </div>
                                                <div style="margin-top:15px;margin-left:100px;" >
                                                    <label <span style="margin-left:-20px;opacity: 0.4; ">NOVEMBER</label>
                                                    <input style="width:28%;margin-left:-20px;" type="text" value="<?= $row['november']; ?>" class="text">
                                                </div>
                                                <div style="margin-top:-68px;">
                                                    <label style="margin-left:260px;opacity: 0.4;">PAID DATE</label>
                                                    <input style="width:22%;margin-left:260px;" type="text" value="<?= $row['date11']; ?>" class="text">
                                                </div>
                                                    <div style="margin-top:15px;margin-left:100px;" >
                                                    <label <span style="margin-left:-20px;opacity: 0.4; ">DECEMBER</label>
                                                    <input style="width:28%;margin-left:-20px;" type="text" value="<?= $row['december']; ?>" class="text">
                                                </div>
                                                <div style="margin-top:-68px;">
                                                    <label style="margin-left:260px;opacity: 0.4;">PAID DATE</label>
                                                    <input style="width:22%;margin-left:260px;" type="text" value="<?= $row['date12']; ?>" class="text">
                                                </div>

                                                
						<?php
                                            }
                                        }
                                        else
                                        {
                                            echo "No Record Found";
                                        }
                                    }
                                  
                                ?>

                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

<h2 class="logout" style="margin-top:1250px;margin-left:-650px;" ><a href="update.php" style="color: white;text-size=15px;">update</a></h2> 
              



</body>
</html>
</body> 
</html>

                       