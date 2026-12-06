<?php include ('header.php'); 

$category = $_GET['view'];

          $qry = "SELECT * FROM items where category='$category'";
          $run = mysqli_query($con, $qry);

          while($row = mysqli_fetch_array($run))
          {
            $id = $row['id'];
            $title  = $row['title'];
            $price = $row['price'];
			$category = $row['category'];
			$image = $row['image'];


?>




<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.0.8/css/all.css">
<style>
.param {
    margin-bottom: 7px;
    line-height: 1.4;
}
.param-inline dt {
    display: inline-block;
}
.param dt {
    margin: 0;
    margin-right: 7px;
    font-weight: 600;
}
.param-inline dd {
    vertical-align: baseline;
    display: inline-block;
}

.param dd {
    margin: 0;
    vertical-align: baseline;
} 

.shopping-cart-wrap .price {
    color: #007bff;
    font-size: 18px;
    font-weight: bold;
    margin-right: 5px;
    display: block;
}
var {
    font-style: normal;
}

.media img {
    margin-right: 1rem;
}
.img-sm {
    width: 150px;
    max-height: 200px;
    object-fit: cover;
}

</style>

<div class="container">

<div class="card">
<table class="table table-hover shopping-cart-wrap">
<thead class="text-muted">
<tr>
  <th scope="col">Product</th>
  <th scope="col" width="120">Quantity</th>
  <th scope="col" width="120">Price</th>
  <th scope="col" width="200" class="text-right"></th>
</tr>
</thead>
<tbody>
<tr>
	<td>
<figure class="media">
	<div class="img-wrap"><img src="<?= 'admin/upload/'.$image ;?>" class="img-responsive img-thumbnail img-sm"></div>
	<figcaption class="media-body">
		<h4 class="title text-truncate">Brand: <?php echo $title; ?></h4>
		
	</figcaption>
</figure> 
	</td>
	<td> 
		<select class="form-control">
			<option>1</option>
			<option>2</option>	
			<option>3</option>	
			<option>4</option>	
		</select> 
	</td>
	<td> 
		<div class="price-wrap"> 
			<var class="price"><h4>Price: <?php echo $price; ?></h4></var> 
			 <a href="order.php?order=<?php echo $price; ?>" class="btn btn-info">Buy Now</a>
		</div> <!-- price-wrap .// -->
	</td>
   
    <?php } ?>
	</tr>
</tbody>
</table>
</div> <!-- card.// -->

</div> 
<!--container end.//-->




<?php include('footer.php'); ?>