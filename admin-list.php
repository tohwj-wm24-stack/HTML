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
	<title>Admins List</title>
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
                        <a href="logout.php" class="btn btn-warning">Logout</a>
                    </div>
                </div>
            </div>
            <div class="col-md-9">
                <div class="card shadow">
                    <div class="card-body">
                        <h4>Admins List</h4>
                        <hr>
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="card bg-success text-white mb-3">
                                    <div class="card-body">
                                        <h5>Total Admins</h5>
                                        <?php
                                        $sql = "SELECT COUNT(*) as total FROM users WHERE role = 'admin'";
                                        $stmt = $conn->prepare($sql);
                                        $stmt->execute();
                                        $result = $stmt->fetch();
                                        echo "<h2>" . $result['total'] . "</h2>";
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Search Form -->
                        <form method="GET" class="mb-4">
                            <div class="input-group">
                                <input type="text" 
                                       name="search" 
                                       class="form-control" 
                                       placeholder="Search by name or username..."
                                       value="<?=htmlspecialchars($search)?>">
                                <button class="btn btn-primary" type="submit">Search</button>
                                <?php if($search): ?>
                                    <a href="admin-list.php" class="btn btn-secondary">Clear</a>
                                <?php endif; ?>
                            </div>
                        </form>

                        <!-- Admins List -->
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Profile</th>
                                        <th>Name</th>
                                        <th>Username</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT * FROM users WHERE role = 'admin'";
                                    if($search) {
                                        $sql .= " AND (fname LIKE :search OR username LIKE :search)";
                                    }
                                    $sql .= " ORDER BY fname";
                                    
                                    $stmt = $conn->prepare($sql);
                                    if($search) {
                                        $searchParam = "%$search%";
                                        $stmt->bindParam(':search', $searchParam);
                                    }
                                    $stmt->execute();
                                    $admins = $stmt->fetchAll();
                                    
                                    if(count($admins) === 0) {
                                        echo '<tr><td colspan="4" class="text-center">No admins found</td></tr>';
                                    } else {
                                        foreach($admins as $a){
                                    ?>
                                    <tr>
                                        <td>
                                            <img src="upload/<?=$a['pp']?>" 
                                                 class="rounded-circle" 
                                                 style="width: 40px; height: 40px; object-fit: cover;">
                                        </td>
                                        <td><?=$a['fname']?></td>
                                        <td><?=$a['username']?></td>
                                        <td>
                                            <?php if($a['id'] != $_SESSION['id']){ ?>
                                            <button class="btn btn-sm btn-danger" 
                                                    onclick="deleteUser(<?=$a['id']?>)">
                                                Delete
                                            </button>
                                            <?php } ?>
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

    <script>
    function deleteUser(id) {
        if(confirm('Are you sure you want to delete this admin?')) {
            window.location.href = 'php/delete-user.php?id=' + id;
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