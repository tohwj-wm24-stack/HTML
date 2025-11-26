<?php 
session_start();

if (isset($_SESSION['id'])) {
    include "db_conn.php";
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Your Cart</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
	<link rel="stylesheet" type="text/css" href="css/style.css">
	<style>
		.cart-image {
			width: 100px;
			height: 100px;
			object-fit: cover;
		}
	</style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="shop.php">Flower Shop</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="shop.php">Home</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" href="cart.php">
                            <i class="fas fa-shopping-cart"></i>
                            Cart
                            <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                                <span class="badge bg-danger"><?=count($_SESSION['cart'])?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php">Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Your Shopping Cart</h2>
        <hr>

        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-danger"><?=$_GET['error']?></div>
        <?php endif; ?>

        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success"><?=$_GET['success']?></div>
        <?php endif; ?>

        <?php if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])): ?>
            <div class="alert alert-info">
                Your cart is empty. <a href="shop.php">Continue shopping</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total = 0;
                        foreach($_SESSION['cart'] as $key => $item):
                            $item_total = $item['price'] * $item['quantity'];
                            $total += $item_total;
                        ?>
                        <tr>
                            <td>
                                <img src="upload/flowers/<?=$item['image']?>" class="cart-image" alt="<?=$item['name']?>">
                            </td>
                            <td><?=$item['name']?></td>
                            <td>RM <?=number_format($item['price'], 2)?></td>
                            <td>
                                <form action="php/update-cart.php" method="POST" class="d-flex align-items-center">
                                    <input type="hidden" name="key" value="<?=$key?>">
                                    <input type="number" name="quantity" class="form-control form-control-sm" 
                                           value="<?=$item['quantity']?>" min="1" style="width: 70px;">
                                    <button type="submit" class="btn btn-sm btn-primary ms-2">Update</button>
                                </form>
                            </td>
                            <td>RM <?=number_format($item_total, 2)?></td>
                            <td>
                                <a href="php/remove-from-cart.php?key=<?=$key?>" class="btn btn-sm btn-danger">Remove</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" class="text-end"><strong>Total:</strong></td>
                            <td><strong>RM <?=number_format($total, 2)?></strong></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="shop.php" class="btn btn-secondary">Continue Shopping</a>
                <a href="checkout.php" class="btn btn-primary">Proceed to Checkout</a>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
</body>
</html>
<?php } else {
    header("Location: login.php");
    exit;
} ?> 