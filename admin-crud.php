<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include "db_conn.php";

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                // Create new user
                $fname = $_POST['fname'];
                $uname = $_POST['uname'];
                $email = $_POST['email'];
                $phone = $_POST['phone'] ?? '';
                $address = $_POST['address'] ?? '';
                $role = $_POST['role'];
                $pass = $_POST['pass'];
                $confirm_pass = $_POST['confirm_pass'] ?? '';
                
                // Check if passwords match
                if ($pass !== $confirm_pass) {
                    header("Location: admin-dashboard.php?error=Passwords do not match");
                    exit;
                }
                
                // Check password strength
                if (strlen($pass) < 8) {
                    header("Location: admin-dashboard.php?error=Password must be at least 8 characters long");
                    exit;
                }
                
                // Check if username or email already exists
                $sql = "SELECT * FROM users WHERE username = ? OR email = ?";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$uname, $email]);
                
                if ($stmt->rowCount() > 0) {
                    header("Location: admin-dashboard.php?error=Username or email already exists");
                    exit;
                }
                
                // Hash password
                $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
                
                // Insert new user
                $sql = "INSERT INTO users (fname, username, email, phone, address, password, role, pp) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, 'default-pp.png')";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$fname, $uname, $email, $phone, $address, $hashed_pass, $role]);
                
                header("Location: admin-dashboard.php?success=User created successfully");
                exit;
                break;
                
            case 'update':
                // Update user
                $id = $_POST['id'];
                $fname = $_POST['fname'];
                $uname = $_POST['uname'];
                $email = $_POST['email'];
                $phone = $_POST['phone'] ?? '';
                $address = $_POST['address'] ?? '';
                $role = $_POST['role'];
                
                // Check if username or email already exists for other users
                $sql = "SELECT * FROM users WHERE (username = ? OR email = ?) AND id != ?";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$uname, $email, $id]);
                
                if ($stmt->rowCount() > 0) {
                    header("Location: admin-dashboard.php?error=Username or email already exists");
                    exit;
                }
                
                // Update user
                $sql = "UPDATE users SET fname=?, username=?, email=?, phone=?, address=?, role=? WHERE id=?";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$fname, $uname, $email, $phone, $address, $role, $id]);
                
                header("Location: admin-dashboard.php?success=User updated successfully");
                exit;
                break;
                
            case 'delete':
                // Delete user
                $id = $_POST['id'];
                
                // Prevent deleting yourself
                if ($id == $_SESSION['id']) {
                    header("Location: admin-dashboard.php?error=You cannot delete your own account");
                    exit;
                }
                
                // Get user info for profile picture deletion
                $sql = "SELECT pp FROM users WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$id]);
                $user = $stmt->fetch();
                
                // Delete user's profile picture if it's not the default
                if ($user && $user['pp'] != 'default-pp.png') {
                    $pp_path = "upload/" . $user['pp'];
                    if (file_exists($pp_path)) {
                        unlink($pp_path);
                    }
                }
                
                // Delete user from database
                $sql = "DELETE FROM users WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$id]);
                
                header("Location: admin-dashboard.php?success=User deleted successfully");
                exit;
                break;
        }
    }
}

// Get all users for display
$sql = "SELECT * FROM users ORDER BY role DESC, id DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="admin-dashboard.php">Admin Dashboard</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="admin-dashboard.php">Users</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin-list.php">Admins</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin-orders.php">Orders</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin-flowers.php">Flowers</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link btn btn-primary text-white me-2" href="#memberRegistration">Register Member</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <?=htmlspecialchars($_GET['success'])?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-danger">
                <?=htmlspecialchars($_GET['error'])?>
            </div>
        <?php endif; ?>

        <!-- Member Registration Section -->
        <div id="memberRegistration" class="card mb-4">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Member Registration</h4>
                <button type="button" class="btn btn-light btn-sm" onclick="toggleRegistrationForm()">
                    <i class="fas fa-chevron-down"></i>
                </button>
            </div>
            <div class="card-body" id="registrationForm">
                <form action="admin-crud.php" method="POST" class="row g-3">
                    <input type="hidden" name="action" value="create">
                    <input type="hidden" name="role" value="user">
                    
                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" name="fname" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control" name="uname" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" name="phone">
                    </div>
                    
                    <div class="col-12">
                        <label class="form-label">Address</label>
                        <textarea class="form-control" name="address" rows="2"></textarea>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="pass" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" name="confirm_pass" required>
                    </div>
                    
                    <div class="col-12">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-user-plus"></i> Register Member
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>User Management</h2>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                Add New User
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $user): ?>
                        <tr>
                            <td><?=htmlspecialchars($user['id'])?></td>
                            <td><?=htmlspecialchars($user['fname'])?></td>
                            <td><?=htmlspecialchars($user['username'])?></td>
                            <td><?=htmlspecialchars($user['email'])?></td>
                            <td><?=htmlspecialchars($user['phone'])?></td>
                            <td><?=htmlspecialchars($user['address'])?></td>
                            <td>
                                <span class="badge bg-<?=$user['role'] === 'admin' ? 'danger' : 'primary'?>">
                                    <?=ucfirst(htmlspecialchars($user['role']))?>
                                </span>
                            </td>
                            <td>
                                <button type="button" 
                                        class="btn btn-sm btn-info" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editUserModal"
                                        data-id="<?=$user['id']?>"
                                        data-fname="<?=htmlspecialchars($user['fname'])?>"
                                        data-uname="<?=htmlspecialchars($user['username'])?>"
                                        data-email="<?=htmlspecialchars($user['email'])?>"
                                        data-phone="<?=htmlspecialchars($user['phone'])?>"
                                        data-address="<?=htmlspecialchars($user['address'])?>"
                                        data-role="<?=htmlspecialchars($user['role'])?>">
                                    Edit
                                </button>
                                <?php if($user['id'] != $_SESSION['id']): ?>
                                    <button type="button" 
                                            class="btn btn-sm btn-danger" 
                                            onclick="deleteUser(<?=$user['id']?>)">
                                        Delete
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="admin-crud.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="create">
                        
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="fname" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="uname" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="tel" class="form-control" name="phone">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" rows="3"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="pass" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <select class="form-control" name="role" required>
                                <option value="user">User</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Add User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="admin-crud.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="id" id="edit_id">
                        
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="fname" id="edit_fname" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="uname" id="edit_uname" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" id="edit_email" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="tel" class="form-control" name="phone" id="edit_phone">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" id="edit_address" rows="3"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <select class="form-control" name="role" id="edit_role" required>
                                <option value="user">User</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
    <script>
        // Handle edit modal data
        document.getElementById('editUserModal').addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            document.getElementById('edit_id').value = button.getAttribute('data-id');
            document.getElementById('edit_fname').value = button.getAttribute('data-fname');
            document.getElementById('edit_uname').value = button.getAttribute('data-uname');
            document.getElementById('edit_email').value = button.getAttribute('data-email');
            document.getElementById('edit_phone').value = button.getAttribute('data-phone');
            document.getElementById('edit_address').value = button.getAttribute('data-address');
            document.getElementById('edit_role').value = button.getAttribute('data-role');
        });

        // Handle delete confirmation
        function deleteUser(id) {
            if (confirm('Are you sure you want to delete this user?')) {
                var form = document.createElement('form');
                form.method = 'POST';
                form.action = 'admin-crud.php';
                
                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'action';
                input.value = 'delete';
                form.appendChild(input);
                
                var input2 = document.createElement('input');
                input2.type = 'hidden';
                input2.name = 'id';
                input2.value = id;
                form.appendChild(input2);
                
                document.body.appendChild(form);
                form.submit();
            }
        }

        function toggleRegistrationForm() {
            const form = document.getElementById('registrationForm');
            const button = document.querySelector('.card-header button');
            if (form.style.display === 'none') {
                form.style.display = 'block';
                button.innerHTML = '<i class="fas fa-chevron-down"></i>';
            } else {
                form.style.display = 'none';
                button.innerHTML = '<i class="fas fa-chevron-up"></i>';
            }
        }
    </script>
</body>
</html> 