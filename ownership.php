<?php include ('header.php'); ?>


<div class="container">
	<div class="row">
		<div class="col-lg-12">
		
<h2>Users Ownership Request</h2>

<br>
<table class="table table-bordered table-responsive">
  <thead>
  <tr>
    <th>Sr No.</th>
	<th>Name</th> 
    <th>Email</th> 
    <th>Mobile</th> 
    <th>Payment Status</th>
    <th>Order Date</th>
	
	<th>Order Status</th>
    
  </tr>
  
</thead>
  
	   
	<?php
		
		$qry = "select * from owner_request ";
		
		$run = mysqli_query($con, $qry);
		$i = 0;
		
		
		while($row = mysqli_fetch_array($run))
		{
			
			$id 	= $row ['id'];
			$name 	= $row ['name'];
			$email 	= $row ['email'];
			$mobile = $row ['mobile'];
			$payment= $row ['payment'];
			
			$date 	= $row ['order_date'];
			$status = $row ['status'];
			
			
			
			$i++;

	?>
	<tbody>
  <tr align="center">

	<td><?php echo $id;?></td>
	<td><?php echo $name;?></td>	
    <td><?php echo $email; ?></td>
    <td><?php echo $mobile; ?></td>
    <td><?php echo $payment; ?></td>
    <td><?php echo $date; ?></td>
  <td> <span class="btn btn-primary"><?php echo $status; ?></span></td>
	
   	
	
  </tr>
  </tbody>
  <?php } ?>
</table>

<?php include('footer.php');?>


