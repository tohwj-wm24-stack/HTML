<?php
session_start();
include "db_conn.php";

// Check if item ID is provided
if (!isset($_GET['id'])) {
    header("Location: shop.php");
    exit();
}

$id = $_GET['id'];

// Get flower details
$sql = "SELECT * FROM flowers WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);
$flower = $stmt->fetch();

if (!$flower) {
    header("Location: shop.php");
    exit();
}

// Get similar flowers (same category)
$similar_sql = "SELECT * FROM flowers WHERE category = ? AND id != ? LIMIT 4";
$similar_stmt = $conn->prepare($similar_sql);
$similar_stmt->execute([$flower['category'], $id]);
$similar_flowers = $similar_stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?=htmlspecialchars($flower['name'])?> - YMT Flower Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;700&display=swap" rel="stylesheet">
    <style>
        .flower-image {
            max-height: 400px;
            object-fit: cover;
            width: 100%;
        }
        .similar-flower {
            height: 200px;
            object-fit: cover;
        }
        .similar-flower:hover {
            opacity: 0.8;
            cursor: pointer;
        }
        .price {
            color: #4CAF50;
            font-size: 1.5rem;
            font-weight: bold;
        }
        .description {
            white-space: pre-line;
        }
    </style>
</head>
<body>
    <?php include "includes/header.php"; ?>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-6">
                <img src="<?=htmlspecialchars($flower['image'])?>" class="flower-image rounded" alt="<?=htmlspecialchars($flower['name'])?>">
            </div>
            <div class="col-md-6">
                <h1 class="mb-3"><?=htmlspecialchars($flower['name'])?></h1>
                <p class="price mb-3">RM <?=number_format($flower['price'], 2)?></p>
                <p class="description mb-4"><?=htmlspecialchars($flower['description'])?></p>
                
                <?php if($flower['stock'] > 0): ?>
                    <form action="add-to-cart.php" method="POST" class="mb-4">
                        <input type="hidden" name="flower_id" value="<?=$flower['id']?>">
                        <div class="mb-3">
                            <label for="quantity" class="form-label">Quantity:</label>
                            <input type="number" class="form-control" id="quantity" name="quantity" 
                                   min="1" max="<?=$flower['stock']?>" value="1" style="width: 100px;">
                        </div>
                        <button type="submit" class="btn btn-primary">Add to Cart</button>
                    </form>
                <?php else: ?>
                    <div class="alert alert-warning">This item is currently out of stock.</div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Product Details</h5>
                        <ul class="list-unstyled">
                            <li><strong>Category:</strong> <?=htmlspecialchars($flower['category'])?></li>
                            <li><strong>Stock Available:</strong> <?=$flower['stock']?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <?php if(!empty($similar_flowers)): ?>
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="mb-4">You May Also Like</h3>
                <div class="row">
                    <?php foreach($similar_flowers as $similar): ?>
                    <div class="col-md-3 col-sm-6 mb-4">
                        <a href="item-details.php?id=<?=$similar['id']?>" class="text-decoration-none">
                            <div class="card h-100">
                                <img src="<?=htmlspecialchars($similar['image'])?>" class="card-img-top similar-flower" alt="<?=htmlspecialchars($similar['name'])?>">
                                <div class="card-body">
                                    <h5 class="card-title text-dark"><?=htmlspecialchars($similar['name'])?></h5>
                                    <p class="card-text text-primary">RM <?=number_format($similar['price'], 2)?></p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 