<?php 
session_start();

if (isset($_SESSION['id']) && isset($_SESSION['fname']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    include "db_conn.php";
    include 'php/User.php';
    $user = getUserById($_SESSION['id'], $conn);
    
    // Get search query if exists
    $search = isset($_GET['search']) ? $_GET['search'] : '';
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Flowers Management</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
	<link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
    <?php if ($user) { ?>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-3">
                <div class="card shadow">
                    <div class="card-body text-center">
                        <img src="upload/<?=$user['pp']?>"
                             class="img-fluid rounded-circle mb-3"
                             style="width: 150px;">
                        <h4><?=$user['fname']?></h4>
                        <p class="text-muted">Administrator</p>
                        <a href="edit.php" class="btn btn-primary mb-2">Edit Profile</a>
                        <a href="admin-dashboard.php" class="btn btn-info mb-2">Users List</a>
                        <a href="admin-list.php" class="btn btn-info mb-2">Admins List</a>
                        <a href="logout.php" class="btn btn-warning">Logout</a>
                    </div>
                </div>
            </div>
            <div class="col-md-9">
                <div class="card shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4>Flowers Management</h4>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFlowerModal">
                                Add New Flower
                            </button>
                        </div>
                        <hr>

                        <!-- Search Form -->
                        <form method="GET" class="mb-4">
                            <div class="input-group">
                                <input type="text" 
                                       name="search" 
                                       class="form-control" 
                                       placeholder="Search by flower name..."
                                       value="<?=htmlspecialchars($search)?>">
                                <button class="btn btn-primary" type="submit">Search</button>
                                <?php if($search): ?>
                                    <a href="flowers.php" class="btn btn-secondary">Clear</a>
                                <?php endif; ?>
                            </div>
                        </form>

                        <!-- Flowers List -->
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT * FROM flowers";
                                    if($search) {
                                        $sql .= " WHERE name LIKE :search";
                                    }
                                    $sql .= " ORDER BY name";
                                    
                                    $stmt = $conn->prepare($sql);
                                    if($search) {
                                        $searchParam = "%$search%";
                                        $stmt->bindParam(':search', $searchParam);
                                    }
                                    $stmt->execute();
                                    $flowers = $stmt->fetchAll();
                                    
                                    if(count($flowers) === 0) {
                                        echo '<tr><td colspan="6" class="text-center">No flowers found</td></tr>';
                                    } else {
                                        foreach($flowers as $flower){
                                    ?>
                                    <tr>
                                        <td>
                                            <img src="upload/flowers/<?=$flower['image']?>" 
                                                 class="img-thumbnail" 
                                                 style="width: 100px; height: 100px; object-fit: cover;">
                                        </td>
                                        <td><?=$flower['name']?></td>
                                        <td><?=$flower['description']?></td>
                                        <td>RM <?=number_format($flower['price'], 2)?></td>
                                        <td><?=$flower['stock']?></td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" 
                                                    onclick="editFlower(<?=htmlspecialchars(json_encode($flower))?>)">
                                                Edit
                                            </button>
                                            <button class="btn btn-sm btn-danger" 
                                                    onclick="deleteFlower(<?=$flower['id']?>)">
                                                Delete
                                            </button>
                                        </td>
                                    </tr>
                                    <?php 
                                        }
                                    } 
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Flower Modal -->
    <div class="modal fade" id="addFlowerModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Flower</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="php/add-flower.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Flower Name</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Price (RM)</label>
                            <input type="number" class="form-control" name="price" step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Stock</label>
                            <input type="number" class="form-control" name="stock" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image(only accept jpg/jpeg)</label>
                            <input type="file" class="form-control" name="image" accept="image/*" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Flower</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Flower Modal -->
    <div class="modal fade" id="editFlowerModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Flower</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="php/edit-flower.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="editFlowerId">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Flower Name</label>
                            <input type="text" class="form-control" name="name" id="editFlowerName" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" id="editFlowerDescription" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Price (RM)</label>
                            <input type="number" class="form-control" name="price" id="editFlowerPrice" step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Stock</label>
                            <input type="number" class="form-control" name="stock" id="editFlowerStock" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Current Image</label>
                            <img id="editFlowerImagePreview" class="img-thumbnail mb-2" style="width: 100px; height: 100px; object-fit: cover;">
                            <input type="file" class="form-control" name="image" accept="image/*">
                            <small class="text-muted">Leave empty to keep current image</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function editFlower(flower) {
        document.getElementById('editFlowerId').value = flower.id;
        document.getElementById('editFlowerName').value = flower.name;
        document.getElementById('editFlowerDescription').value = flower.description;
        document.getElementById('editFlowerPrice').value = flower.price;
        document.getElementById('editFlowerStock').value = flower.stock;
        document.getElementById('editFlowerImagePreview').src = 'upload/flowers/' + flower.image;
        
        new bootstrap.Modal(document.getElementById('editFlowerModal')).show();
    }

    function deleteFlower(id) {
        if(confirm('Are you sure you want to delete this flower?')) {
            window.location.href = 'php/delete-flower.php?id=' + id;
        }
    }
    </script>
    <?php }else { 
        header("Location: admin-login.php");
        exit;
    } ?>
</body>
</html>

<?php }else {
	header("Location: admin-login.php");
	exit;
} ?> 