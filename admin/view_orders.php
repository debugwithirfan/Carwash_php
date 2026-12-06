<?php include ('header.php'); ?>


<div class="container">
	<div class="row">
		<div class="col-lg-12">
		
<h2>Users Orders</h2>

<br>
<table class="table table-bordered table-responsive">
  <thead>
  <tr>
    <th>Sr No.</th>
	<th>Name</th> 
    <th>Email</th> 
    <th>Mobile</th> 
    <th>City</th>
	<th>Service Name</th>
	<th>Total Bill</th>
	<th>Mechanic Name</th>
    <th>Order Date</th>
	<th> Action </th>
	<th>Order Status</th>
    
  </tr>
  
</thead>
  
	   
	<?php
		
		$qry = "select * from orders  ";
		
		$run = mysqli_query($con, $qry);
		$i = 0;
		
		
		while($row = mysqli_fetch_array($run))
		{
			
			$id 	= $row ['id'];
			$name 	= $row ['name'];
			$email 	= $row ['email'];
			$mobile = $row ['mobile'];
			$city 	= $row ['city'];
			$item 	= $row ['service_name'];
			$bill 	= $row ['payment'];
			$mname 	= $row ['mechanic'];
			$date 	= $row ['order_date'];
			$status = $row ['status'];
			
			
			
			$i++

	?>
	<tbody>
  <tr align="center">

	<td><?php echo $id;?></td>
	<td><?php echo $name;?></td>	
    <td><?php echo $email; ?></td>
    <td><?php echo $mobile; ?></td>
    <td><?php echo $city; ?></td>
	<td><?php echo $item; ?></td>
	<td><?php echo $bill; ?></td>
	<td><?php echo $mname; ?></td>
    <td><?php echo $date; ?></td>
	
	
    <td> 
 <a href="assign.php?approve=<?php echo $id ?>" class="btn btn-success">Assign To Mechanic</a> </td>
 
  <td> <span class="btn btn-primary"><?php echo $status; ?></span></td>
	
   	
	
  </tr>
  </tbody>
  <?php } ?>
</table>
</div>
<?php include('../footer.php');?>


