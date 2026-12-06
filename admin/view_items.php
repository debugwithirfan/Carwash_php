<?php include('header.php'); ?>
<?php
// Handle update submission
if (isset($_POST['update'])) {
    $id = $_POST['edit_id'];
    $title = $_POST['title'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    // If image updated
    if (!empty($_FILES['image']['name'])) {
        $image_name = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($image_tmp, "upload/$image_name");

        $update = "UPDATE items SET title='$title', price='$price', stock='$stock', image='$image_name' WHERE id='$id'";
    } else {
        $update = "UPDATE items SET title='$title', price='$price', stock='$stock' WHERE id='$id'";
    }

    mysqli_query($con, $update);
    echo "<script>window.location='view_items.php';</script>";
}

// Load record for editing
$edit_mode = false;
$edit_data = array('id' => '', 'title' => '', 'price' => '', 'stock' => '', 'image' => '');
if (isset($_GET['edit_item'])) {
    $edit_id = $_GET['edit_item'];
    $edit_query = mysqli_query($con, "SELECT * FROM items WHERE id='$edit_id'");
    if (mysqli_num_rows($edit_query) > 0) {
        $edit_data = mysqli_fetch_assoc($edit_query);
        $edit_mode = true;
    }
}
?>

<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <center>
                <h2>Manage Car Services</h2><br>

                <!-- Edit Form -->
                <?php if ($edit_mode): ?>
                <form method="post" enctype="multipart/form-data" class="form-inline" style="margin-bottom: 20px;">
                    <input type="hidden" name="edit_id" value="<?php echo $edit_data['id']; ?>">
                    <input type="text" name="title" class="form-control" value="<?php echo $edit_data['title']; ?>" required placeholder="Title">
                    <input type="text" name="price" class="form-control" value="<?php echo $edit_data['price']; ?>" required placeholder="Price">
                    <input type="number" name="stock" class="form-control" value="<?php echo $edit_data['stock']; ?>" required placeholder="Stock">
                    <input type="file" name="image" class="form-control">
                    <button type="submit" name="update" class="btn btn-primary">Update</button>
                    <a href="view_items.php" class="btn btn-default">Cancel</a>
                </form>
                <?php endif; ?>

                <!-- Table -->
                <table class="table table-bordered" id="servicesTable">
                    <thead>
                        <tr align="center">
                            <th>ID</th>
                            <th>Title</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Image</th>
                            <th>Action</th>
                             <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $qry = "SELECT * FROM items";
                    $run = mysqli_query($con, $qry);
                    while ($row = mysqli_fetch_array($run)) {
                        $id = $row['id'];
                        $title = $row['title'];
                        $price = $row['price'];
                        $stock = $row['stock'];
                        $img = $row['image'];
                    ?>
                        <tr align="center">
                            <td><?php echo $id; ?></td>
                            <td><?php echo $title; ?></td>
                            <td><?php echo $price; ?></td>
                            <td><?php echo $stock; ?></td>
                            <td><img src="upload/<?php echo $img; ?>" height="50" width="50"></td>
                            <td><a href="view_items.php?edit_item=<?php echo $id; ?>" class="btn btn-info">Edit</a></td>
                            <td><a href="delete_ads.php?delete_item=<?php echo $id; ?>" class="btn btn-danger" onclick="return confirm('Are you sure to delete this item?');">Delete</a></td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>

            </center>
        </div>
    </div>
</div>

<?php include('../footer.php'); ?>

<!-- Add DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function() {
    $('#servicesTable').DataTable({
        "pageLength": 5
    });
});
</script>
