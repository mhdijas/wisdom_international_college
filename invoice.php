<?php require "config.php"; ?>
<html>
	<head>
		<title>Create Invoice For Fees Payment.</title>
	<link rel = "stylesheet" href = "invoice.css">	
	</head>
	<body style= "background: url(https://picsum.photos/id/1004/5616/3744) no-repeat   center center #505050">
		<div>
			<h1>Create Invoice For Fees Payment.</h1><hr>
			<?php
				if(isset($_POST["submit"])){
					$invoice_no=$_POST["invoice_no"];
					$invoice_date=date("Y-m-d",strtotime($_POST["invoice_date"]));
					$sname=mysqli_real_escape_string($con,$_POST["sname"]);
					$saddress=mysqli_real_escape_string($con,$_POST["saddress"]);
					$scity=mysqli_real_escape_string($con,$_POST["scity"]);
					$grand_total=mysqli_real_escape_string($con,$_POST["grand_total"]);
					
					$sql="insert into invoice (INVOICE_NO,INVOICE_DATE,SNAME,SADDRESS,SCITY,GRAND_TOTAL) values ('{$invoice_no}','{$invoice_date}','{$sname}','{$saddress}','{$scity}','{$grand_total}') ";
					if($con->query($sql)){
						$sid=$con->insert_id;
						
						$sql2="insert into invoice_products (SID,MNAME,AMOUNT,TOTAL) values ";
						$rows=[];
						for($i=0;$i<count($_POST["mname"]);$i++)
						{
							$mname=mysqli_real_escape_string($con,$_POST["mname"][$i]);
							$amount=mysqli_real_escape_string($con,$_POST["amount"][$i]);
							
							$total=mysqli_real_escape_string($con,$_POST["total"][$i]);
							$rows[]="('{$sid}','{$mname}','{$amount}','{$total}')";
						}
						$sql2.=implode(",",$rows);
						if($con->query($sql2)){
							echo "<div>Invoice Added. <a href='print.php?id={$sid}' target='_BLANK'>Click</a> here to Print Invoice</div>";
						}else{
							echo "<div>Invoice Added Failed.</div>";
						}
					}else{
						echo "<div>Invoice Added Failed.</div>";
					}
				}
				
			?>
			<form method='post' action='invoice.php' autocomplete='off'>
				<div>
					<div>
						<h5>Invoice Details</h5>
						<div>
							<label>Invoice No</label>
							<input type='text' name='invoice_no' required class="signin">
						</div><br>
						<div>
							<label>Invoice Date</label>
							<input type='text' name='invoice_date' id='date' required class="signin">
						</div>
					</div>
					<div>
						<h5>Student Details</h5>
						<div>
							<label>Name</label>
							<input type='text' name='sname' required class="signin">
						</div><br>
						<div>
							<label>Address</label>
							<input type='text' name='saddress' required class="signin">
						</div><br>
						<div>
							<label>City</label>
							<input type='text' name='scity' required class="signin">
						</div><br>
					</div>
				</div>
				<div>
					<div>
						<h5>Fees Details</h5>
						<table>
							<thead>
								<tr>
									<th>Month</th>
									<th>Amount</th>
									
									<th>Total</th>
									
								</tr>
							</thead>
							<tbody id='product_tbody'>
								<tr>
									<td><input type='text' required name='mname[]' class="signin"></td>
									<td><input type='text' required name='amount[]' class="signin"></td>
									
									<td><input type='text' required name='total[]' class="signin"></td>
									
								</tr>
							</tbody>
							<tfoot>
								<tr>
									
									<td colspan='2' class='text-right'>Total</td>
									<td><input type='text' name='grand_total' id='grand_total' class="signin" required></td>
								</tr>
							</tfoot>
						</table>
						<input type='submit' name='submit' value='Save Invoice'>
					</div>
				</div>
			</form>
		</div>
		<script>
			$(document).ready(function(){
				$("#date").datepicker({
					dateFormat:"dd-mm-yy"
				});
				
				$("#btn-add-row").click(function(){
					var row="<tr> <td><input type='text' required name='mname[]' class='form-control'></td> <td><input type='text' required name='amount[]' class='form-control price'></td> <td><input type='text' required name='total[]' class='form-control total'></td> <td><input type='button' value='x' class='btn btn-danger btn-sm btn-row-remove'> </td> </tr>";
					$("#product_tbody").append(row);
				});
				
				$("body").on("click",".btn-row-remove",function(){
					if(confirm("Are You Sure?")){
						$(this).closest("tr").remove();
						grand_total();
					}
				});

				$("body").on("keyup",".amount",function(){
					var price=Number($(this).val());
					var qty=Number($(this).closest("tr").find(".qty").val());
					$(this).closest("tr").find(".total").val(amount*qty);
					grand_total();
				});
				
				$("body").on("keyup",".qty",function(){
					var qty=Number($(this).val());
					var amount=Number($(this).closest("tr").find(".amount").val());
					$(this).closest("tr").find(".total").val(amount*qty);
					grand_total();
				});			
				
				function grand_total(){
					var tot=0;
					$(".total").each(function(){
						tot+=Number($(this).val());
					});
					$("#grand_total").val(tot);
				}
			});
		</script>
	</body>
</html>