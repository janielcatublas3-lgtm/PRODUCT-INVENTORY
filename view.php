<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
</head>
<body>

    <div class="container mt-5">
        <div class="row mb-4">
            <div class="col text-center">
                <h1>Inventory</h1>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col text-center">
                <a href="index.php" class="btn btn-primary">Add Product</a>
                <a href="view.php" class="btn btn-secondary">View Product</a>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <h2 class="text-center">Product List</h2>

                <table class="table table-bordered table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Action 1</th>
                            <th>Action 2</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include "conn.php";
                        $get_data = mysqli_query($conn, "SELECT * FROM product");
                        while($row = mysqli_fetch_array($get_data)) {
                        ?>
                            <tr>
                                <td><?php echo $row['PN']; ?></td>
                                <td><?php echo $row['Price']; ?></td>
                                <td><?php echo $row['QTY']; ?></td>
                                <td>
                                    <a href="update.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Update</a>
                                </td>
                                <td>
                                    <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>
