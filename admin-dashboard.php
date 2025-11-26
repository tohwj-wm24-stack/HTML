<?php 
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include "db_conn.php";

// Get total number of users
$sql = "SELECT COUNT(*) as total FROM users WHERE role = 'user'";
$stmt = $conn->prepare($sql);
$stmt->execute();
$total_users = $stmt->fetch()['total'];

// Get total number of orders
$sql = "SELECT COUNT(*) as total FROM orders";
$stmt = $conn->prepare($sql);
$stmt->execute();
$total_orders = $stmt->fetch()['total'];

// Get total number of flowers
$sql = "SELECT COUNT(*) as total FROM flowers";
$stmt = $conn->prepare($sql);
$stmt->execute();
$total_flowers = $stmt->fetch()['total'];
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Admin Dashboard</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
	<link rel="stylesheet" type="text/css" href="css/style.css">
	<style>
		.dashboard-card {
			transition: transform 0.3s ease;
			border-radius: 15px;
			box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
		}
		.dashboard-card:hover {
			transform: translateY(-5px);
		}
		.card-icon {
			font-size: 2.5rem;
			margin-bottom: 1rem;
		}
		.nav-link {
			transition: all 0.3s ease;
		}
		.nav-link:hover {
			background-color: rgba(0, 0, 0, 0.05);
			border-radius: 5px;
		}
		.table-hover tbody tr:hover {
			background-color: rgba(0, 0, 0, 0.02);
		}
		.action-buttons .btn {
			margin: 0 2px;
			transition: all 0.3s ease;
		}
		.action-buttons .btn:hover {
			transform: scale(1.05);
		}
	</style>
</head>
<body class="bg-light">
	<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
		<div class="container">
			<a class="navbar-brand" href="admin-dashboard.php">
				<i class="fas fa-crown me-2"></i>Admin Dashboard
			</a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarNav">
				<ul class="navbar-nav me-auto">
					<li class="nav-item">
						<a class="nav-link active" href="admin-dashboard.php">
							<i class="fas fa-users me-1"></i>Users
						</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="admin-list.php">
							<i class="fas fa-user-shield me-1"></i>Admins
						</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="admin-orders.php">
							<i class="fas fa-shopping-cart me-1"></i>Orders
						</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="php\add-flower.php">
							<i class="fas fa-spa me-1"></i>Flowers
						</a>
					</li>
				</ul>
				<ul class="navbar-nav">
					<li class="nav-item">
						<a class="nav-link" href="logout.php">
							<i class="fas fa-sign-out-alt me-1"></i>Logout
						</a>
					</li>
				</ul>
			</div>
		</div>
	</nav>

	<div class="container mt-4">
		<div class="row">
			<div class="col-md-4 mb-4">
				<div class="card dashboard-card bg-primary text-white">
					<div class="card-body text-center">
						<i class="fas fa-users card-icon"></i>
						<h5 class="card-title">Total Users</h5>
						<p class="card-text display-4"><?=$total_users?></p>
					</div>
				</div>
			</div>
			<div class="col-md-4 mb-4">
				<div class="card dashboard-card bg-success text-white">
					<div class="card-body text-center">
						<i class="fas fa-shopping-cart card-icon"></i>
						<h5 class="card-title">Total Orders</h5>
						<p class="card-text display-4"><?=$total_orders?></p>
					</div>
				</div>
			</div>
			<div class="col-md-4 mb-4">
				<div class="card dashboard-card bg-info text-white">
					<div class="card-body text-center">
						<i class="fas fa-spa card-icon"></i>
						<h5 class="card-title">Total Flowers</h5>
						<p class="card-text display-4"><?=$total_flowers?></p>
					</div>
				</div>
			</div>
		</div>

		<div class="card shadow-sm">
			<div class="card-header bg-white d-flex justify-content-between align-items-center">
				<h4 class="mb-0">
					<i class="fas fa-users me-2"></i>User Management
				</h4>
			</div>
			<div class="card-body">
				<?php if(isset($_GET['success'])): ?>
					<div class="alert alert-success alert-dismissible fade show">
						<i class="fas fa-check-circle me-2"></i><?=htmlspecialchars($_GET['success'])?>
						<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
					</div>
				<?php endif; ?>
				
				<?php if(isset($_GET['error'])): ?>
					<div class="alert alert-danger alert-dismissible fade show">
						<i class="fas fa-exclamation-circle me-2"></i><?=htmlspecialchars($_GET['error'])?>
						<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
					</div>
				<?php endif; ?>

				<!-- Add Search Form -->
				<form method="GET" class="mb-4">
					<div class="input-group">
						<input type="text" 
							   name="search" 
							   class="form-control" 
							   placeholder="Search by name, username, or email..."
							   value="<?=htmlspecialchars($_GET['search'] ?? '')?>">
						<button class="btn btn-primary" type="submit">
							<i class="fas fa-search"></i> Search
						</button>
						<?php if(isset($_GET['search']) && $_GET['search'] !== ''): ?>
							<a href="admin-dashboard.php" class="btn btn-secondary">
								<i class="fas fa-times"></i> Clear
							</a>
						<?php endif; ?>
					</div>
				</form>

				<div class="table-responsive">
					<table class="table table-hover">
						<thead class="table-light">
							<tr>
								<th>ID</th>
								<th>Name</th>
								<th>Username</th>
								<th>Email</th>
								<th>Actions</th>
							</tr>
						</thead>
						<tbody>
							<?php
							// Get search term if it exists
							$search = isset($_GET['search']) ? trim($_GET['search']) : '';
							
							// Modify the SQL query to include search
							$sql = "SELECT * FROM users WHERE role = 'user'";
							if($search !== '') {
								$sql .= " AND (fname LIKE :search OR username LIKE :search OR email LIKE :search)";
							}
							$sql .= " ORDER BY id DESC";
							
							$stmt = $conn->prepare($sql);
							if($search !== '') {
								$searchParam = "%$search%";
								$stmt->bindParam(':search', $searchParam);
							}
							$stmt->execute();
							$users = $stmt->fetchAll();
							
							if(count($users) > 0):
								foreach($users as $user):
							?>
								<tr>
									<td><?=htmlspecialchars($user['id'])?></td>
									<td><?=htmlspecialchars($user['fname'])?></td>
									<td><?=htmlspecialchars($user['username'])?></td>
									<td><?=htmlspecialchars($user['email'])?></td>
									<td class="action-buttons">
										<a href="edit.php?id=<?=$user['id']?>" class="btn btn-sm btn-info">
											<i class="fas fa-edit"></i> Edit
										</a>
										<a href="php/delete-user.php?id=<?=$user['id']?>" 
										   class="btn btn-sm btn-danger" 
										   onclick="return confirm('Are you sure you want to delete this user?')">
											<i class="fas fa-trash"></i> Delete
										</a>
									</td>
								</tr>
							<?php
								endforeach;
							else:
							?>
								<tr>
									<td colspan="5" class="text-center py-4">
										<i class="fas fa-users-slash fa-2x text-muted mb-3 d-block"></i>
										<p class="text-muted mb-0">
											<?php echo $search ? 'No users found matching your search.' : 'No users found.'; ?>
										</p>
									</td>
								</tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>