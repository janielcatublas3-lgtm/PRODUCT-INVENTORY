<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
</head>
<style>
body{
    background: linear-gradient(to right, lightgreen, lightblue);
}


</style>
<body>

    <div class="container mt-5">
        <div class="row mb-4">
            <div class="col">
                <h1 class="text-center">Inventory</h1>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col text-center">
                <a href="index.php" class="btn btn-info">Add Product</a>
                <a href="view.php" class="btn btn-primary">View Product</a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 offset-md-3">
                <form action="process.php" method="POST">
                    <div class="form-group">
                        <label for="productName">Product Name</label>
                        <input type="text" class="form-control" id="productName" name="pn" required>
                    </div>

                    <div class="form-group">
                        <label for="price">Price</label>
                        <input type="number" class="form-control" id="price" name="pr" required>
                    </div>

                    <div class="form-group">
                        <label for="quantity">Quantity</label>
                        <input type="number" class="form-control" id="quantity" name="qty" required>
                    </div>

                    <button type="submit" name="add_product" class="btn btn-info btn-block">Add Product</button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>
