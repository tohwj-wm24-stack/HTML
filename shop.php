<?php
session_start();
include "db_conn.php";

// Pagination settings
$items_per_page = 6;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $items_per_page;

// Get total number of flowers
$count_sql = "SELECT COUNT(*) as total FROM flowers WHERE stock > 0";
if(isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $_GET['search'];
    $count_sql .= " AND name LIKE :search";
}

$count_stmt = $conn->prepare($count_sql);
if(isset($search)) {
    $searchParam = "%$search%";
    $count_stmt->bindParam(':search', $searchParam);
}
$count_stmt->execute();
$total_items = $count_stmt->fetch()['total'];
$total_pages = ceil($total_items / $items_per_page);

// Ensure page number is valid
if($page < 1) $page = 1;
if($page > $total_pages) $page = $total_pages;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>YMT Flower Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <style>
        .flower-card {
            transition: transform 0.3s;
        }
        .flower-card:hover {
            transform: translateY(-5px);
        }
        .flower-image {
            height: 200px;
            object-fit: cover;
        }
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            padding: 3px 6px;
            border-radius: 50%;
            background: red;
            color: white;
            font-size: 12px;
        }
        .pagination {
            justify-content: center;
            margin-top: 20px;
        }
        .navbar-brand {
            font-family: 'Dancing Script', cursive;
            font-size: 2rem;
            color: #4CAF50;
        }
        .welcome-heading {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: #d63384;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="shop.php">YMT Flower Shop</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="shop.php">Home</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <?php if(isset($_SESSION['id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="cart.php">
                                Cart
                                <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                                    <span class="cart-badge"><?=count($_SESSION['cart'])?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="order-history.php">View Purchase</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="profile.php">Profile</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="signup.php">Sign Up</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row mb-4">
            <div class="col-md-6">
                <h2 class="welcome-heading">Welcome to YMT Flower Shop</h2>
            </div>
            <div class="col-md-6">
                <form class="d-flex" method="GET">
                    <input type="hidden" name="page" value="1">
                    <input class="form-control me-2" type="search" name="search" placeholder="Search flowers..." value="<?=isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''?>">
                    <button class="btn btn-outline-primary" type="submit">Search</button>
                </form>
            </div>
        </div>

        <div class="row">
            <?php
            $sql = "SELECT * FROM flowers WHERE stock > 0";
            if(isset($_GET['search']) && !empty($_GET['search'])) {
                $search = $_GET['search'];
                $sql .= " AND name LIKE :search";
            }
            $sql .= " ORDER BY name LIMIT :limit OFFSET :offset";

            $stmt = $conn->prepare($sql);
            if(isset($search)) {
                $searchParam = "%$search%";
                $stmt->bindParam(':search', $searchParam);
            }
            $stmt->bindParam(':limit', $items_per_page, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            $flowers = $stmt->fetchAll();

            if(count($flowers) === 0) {
                echo '<div class="col-12"><div class="alert alert-info">No flowers found</div></div>';
            } else {
                foreach($flowers as $flower) {
            ?>
            <div class="col-md-4 mb-4">
                <div class="card flower-card h-100">
                    <img src="upload/flowers/<?=$flower['image']?>" class="card-img-top flower-image" alt="<?=$flower['name']?>">
                    <div class="card-body">
                        <h5 class="card-title"><?=$flower['name']?></h5>
                        <p class="card-text"><?=$flower['description']?></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">RM <?=number_format($flower['price'], 2)?></h6>
                                <small class="text-muted">Stock: <?=$flower['stock']?></small>
                            </div>
                            <?php if(isset($_SESSION['id'])): ?>
                                <form action="php/add-to-cart.php" method="POST" class="d-flex align-items-center">
                                    <input type="hidden" name="flower_id" value="<?=$flower['id']?>">
                                    <input type="number" name="quantity" class="form-control form-control-sm me-2" 
                                           value="1" min="1" max="<?=$flower['stock']?>" style="width: 60px;">
                                    <button type="submit" class="btn btn-primary btn-sm">Add to Cart</button>
                                </form>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-primary btn-sm">Login to Buy</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
                }
            }
            ?>
        </div>

        <?php if($total_pages > 1): ?>
        <nav aria-label="Page navigation">
            <ul class="pagination">
                <?php if($page > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?=$page-1?><?=isset($_GET['search']) ? '&search='.urlencode($_GET['search']) : ''?>" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
                <?php endif; ?>
                
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?=$i == $page ? 'active' : ''?>">
                        <a class="page-link" href="?page=<?=$i?><?=isset($_GET['search']) ? '&search='.urlencode($_GET['search']) : ''?>"><?=$i?></a>
                    </li>
                <?php endfor; ?>
                
                <?php if($page < $total_pages): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?=$page+1?><?=isset($_GET['search']) ? '&search='.urlencode($_GET['search']) : ''?>" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
</body>
</html> 