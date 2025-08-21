<?php 
session_start(); 
$conn=mysqli_connect("localhost","root","","project"); 
if (!isset($_SESSION['index_no'])) { 
header("location:loginh.php"); 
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

<h1 style="font-size:40px;margin-left:100px;margin-top:20px;">WELCOME <?php echo $_SESSION['index_no'] ?></h1><br><br><br>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funda of Web IT</title>
    <link rel="stylesheet" href="studentwel.css" >
    

</head>
<body>

   <br><br>

<div class="card-header text-center">
          <h4 style="font-size:25px;margin-left:-400px;margin-top:80px;color:#ff6a06;">STUDENT DETAILS ARE</h4>
                    </div><br>

    <div style="margin-top:450px; " class="container">
        <div class="row justify-content-center">
            <div class="col-md-7">

                <div class="card mt-5">
                    


                    <div style="margin-left:-100px;margin-top:-300px;"class="card-body">
<div style="margin-left:-450px;">

                        <form "action="" method="GET">
                            <div  class="row" style= "background: url(https://picsum.photos/id/1004/5616/3744) no-repeat   center center #505050;box-shadow: 0px 30px 60px -5px #000; height:300px; width:500px;">
                                <h5 style="color:white;font-size:20px;margin-top:-200px; padding-top: 10px; padding-left: 150px;padding-top: 60px;"> Enter The Index No:</h5>
                                <div class="col-md-8" style="margin-top: 20px;">
                                    <input type="text" name="index_no" value="<?php if(isset($_GET['index_no'])){echo $_GET['index_no'];} ?>" class="text" >
                                </div>

                     <button class="search" input type="submit" name="save" value="Search">    
                      search
                      </button>     
                            </div>
                        </form>


                        <div class="row" style= "background: url(https://picsum.photos/id/1004/5616/3744) no-repeat   center center #505050; width:350px; height:500px; box-shadow:0px 30px 60px -5px #000;height:600px; width:500px;">
                            <div class="col-md-12">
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
                                                    <label for="" style="padding-left:50px;"><span>FIRST NAME</span></label> 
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
</div>

<div class="row">
                            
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
              <h2  class="logout" ><a href="loginh.php" style="color: white;">Logout</a></h2> 
<div style="margin-right:55px;">

   <div style= "background: url(https://picsum.photos/id/1004/5616/3744) no-repeat    #505050;box-shadow:0px 30px 60px -5px #000;height:1060px; width:500px;margin-top:-35px;">
                     
                                                <div style="margin-top:100px;margin-left:140px;margin-right:100px; ">
<br><br><br><br>
                                                    <label ><span style="color:white;opacity: 0.4;  font-family: 'Montserrat', sans-serif;margin-left:-50px;">JANUARY</span></label> 
                                                    <input type="text"  style= "margin-left:-50px;width:38%;" class="text" value="<?= $row['january']; ?>">
                                               
                                            
                                                    <div style="margin-top:-68px;">
                                                    <label><span style="margin-left:120px;opacity: 0.4; " >PAID DATE</span></label>
                                                    <input style="margin-left:120px;width:38%;" type="text" class="text" value="<?= $row['date1']; ?>" >
                                                     
                                                      <br>
                                               
                                                    <label > <span style="margin-left:-50px;opacity: 0.4; ">FEBRUARY</label>
                                                    <input style= "margin-left:-50px;width:38%;" type="text" class="text" value="<?= $row['february']; ?>" class="form-control">
                                               
                                                    <div style="margin-top:-70px;">
                                                    <label><span style="margin-left:120px;opacity: 0.4; " >PAID DATE</span></label>
                                                    <input style= "margin-left:120px;width:38%;" type="text" class="text" value="<?= $row['date2']; ?>" class="form-control">
                                                
<br>
                                                    <label <span style="margin-left:-50px;opacity: 0.4; ">MARCH</label>
                                                    <input style= "margin-left:-50px;width:38%;" type="text" class="text" value="<?= $row['march']; ?>" class="form-control">
                                               
                                                <div style="margin-top:-70px;">
                                                    <label ><span style="margin-left:120px;opacity: 0.4; " >PAID DATE</label>
                                                    <input style= "margin-left:120px;width:38%;" type="text" class="text" value="<?= $row['date3']; ?>" class="form-control">
                                                
<br>
                                                    <label><span style="margin-left:-50px;opacity: 0.4; ">APRIL</label>
                                                    <input style= "margin-left:-50px;width:38%;" type="text" class="text" value="<?= $row['april']; ?>" class="form-control">
                                                
						<div style="margin-top:-70px;">
                                                    <label><span style="margin-left:120px;opacity: 0.4; " > PAID DATE</label>
                                                    <input style= "margin-left:120px;width:38%;" type="text" class="text" value="<?= $row['date4']; ?>" class="form-control">
                                                <br>
                                                    <label> <span style="margin-left:-50px;opacity: 0.4; ">MAY</label>
                                                    <input style= "margin-left:-50px;width:38%;" type="text" class="text" value="<?= $row['may']; ?>" class="form-control">
                                               
						<div style="margin-top:-70px;">
                                                    <label ><span style="margin-left:120px;opacity: 0.4; " >PAID DATE</label>
                                                    <input style= "margin-left:120px;width:38%;" type="text" class="text" value="<?= $row['date5']; ?>" class="form-control">
                                                <br>
                                                    <label><span style="margin-left:-50px;opacity: 0.4; ">JUNE</label>
                                                    <input style= "margin-left:-50px;width:38%;" type="text" class="text" value="<?= $row['june']; ?>" class="form-control">
                                                
						<div style="margin-top:-70px;">
                                                    <label><span style="margin-left:120px;opacity: 0.4; ">PAID DATE</label>
                                                    <input  style= "margin-left:120px;width:38%;" type="text" class="text" value="<?= $row['date6']; ?>" class="form-control">
                                                <br>
                                                    <label> <span style="margin-left:-50px;opacity: 0.4; ">JULY</label>
                                                    <input  style= "margin-left:-50px;width:38%;" type="text" class="text" value="<?= $row['july']; ?>" class="form-control">
                                                
						<div style="margin-top:-70px;">
                                                    <label><span style="margin-left:120px;opacity: 0.4; ">PAID DATE</label>
                                                    <input style= "margin-left:120px;width:38%;" type="text" class="text" value="<?= $row['date7']; ?>" class="form-control">
                                            <br>
                                                    <label> <span style="margin-left:-50px;opacity: 0.4; ">AUGUST</label>
                                                    <input style= "margin-left:-50px;width:38%;" type="text" class="text" value="<?= $row['august']; ?>" class="form-control">
                                               
                                                <div style="margin-top:-70px;">
						  <label><span style="margin-left:120px;opacity: 0.4; ">PAID DATE</label>
                                                    <input style= "margin-left:120px;width:38%;"type="text" class="text" value="<?= $row['date8']; ?>" class="form-control">
                                               <br>
                                                    <label><span style="margin-left:-50px;opacity: 0.4; ">SEPTEMBER</label>
                                                    <input style= "margin-left:-50px;width:38%;" type="text" class="text" value="<?= $row['september']; ?>" class="form-control">
                                               
                                                 <div style="margin-top:-70px;">
                                                    <label><span style="margin-left:120px;opacity: 0.4; ">PAID DATE</label>
                                                    <input style= "margin-left:120px;width:38%;" type="text" class="text" value="<?= $row['date9']; ?>" class="form-control">
                                              <br>
                                                    <label><span style="margin-left:-50px;opacity: 0.4; ">OCTOBER</label>
                                                    <input style= "margin-left:-50px;width:38%;" type="text" class="text" value="<?= $row['october']; ?>" class="form-control">
                                                 <div style="margin-top:-70px;">
                                                    <label><span style="margin-left:120px;opacity: 0.4; ">PAID DATE</label>
                                                    <input style= "margin-left:120px;width:38%;" type="text" class="text" value="<?= $row['date10']; ?>" class="form-control">
                                                <br>
                                                    <label><span style="margin-left:-50px;opacity: 0.4; ">NOVEMBER</label>
                                                    <input style= "margin-left:-50px;width:38%;" type="text" class="text" value="<?= $row['november']; ?>" class="form-control">

                                                <div style="margin-top:-70px;">
                                                    <label><span style="margin-left:120px;opacity: 0.4; ">PAID DATE</label>
                                                    <input style= "margin-left:120px;width:38%;" type="text" class="text" value="<?= $row['date11']; ?>" class="form-control">
                                               <br>
                                                    <label><span style="margin-left:-50px;opacity: 0.4; ">DECEMBER</label>
                                                    <input style= "margin-left:-50px;width:38%;" type="text" class="text" value="<?= $row['december']; ?>" class="form-control">
                                            
                                                <div style="margin-top:-70px;">
                                                    <label><span style="margin-left:120px;opacity: 0.4; ">PAID DATE</label>
                                                    <input style= "margin-left:120px;width:38%;" type="text" class="text" value="<?= $row['date12']; ?>" class="form-control">
                                                


                                                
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
</div>
</div>

        





</body>
</html>
</body> 
</html>
