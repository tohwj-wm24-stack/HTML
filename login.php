<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
	<link rel="stylesheet" type="text/css" href="css/style.css">
	<script>
		function validatePassword() {
			const password = document.getElementById('password').value;
			const errorDiv = document.getElementById('passwordError');
			
			// Check if password is at least 8 characters
			if (password.length < 8) {
				errorDiv.textContent = 'Password must be at least 8 characters long';
				return false;
			}
			
			// Check if password contains at least one number
			if (!/\d/.test(password)) {
				errorDiv.textContent = 'Password must contain at least one number';
				return false;
			}
			
			// Check if password contains at least one letter
			if (!/[a-zA-Z]/.test(password)) {
				errorDiv.textContent = 'Password must contain at least one letter';
				return false;
			}
			
			errorDiv.textContent = '';
			return true;
		}
	</script>
</head>
<body>
    <div class="d-flex justify-content-center align-items-center vh-100">
    	
    	<form class="shadow w-450 p-3" 
    	      action="php/login.php" 
    	      method="post"
    	      onsubmit="return validatePassword()">

    		<h4 class="display-4  fs-1">LOGIN</h4><br>
    		<?php if(isset($_GET['error'])){ ?>
    		<div class="alert alert-danger" role="alert">
			  <?php echo $_GET['error']; ?>
			</div>
		    <?php } ?>

		  <div class="mb-3">
		    <label class="form-label">User name</label>
		    <input type="text" 
		           class="form-control"
		           name="uname"
		           value="<?php echo (isset($_GET['uname']))?$_GET['uname']:"" ?>">
		  </div>

		  <div class="mb-3">
		    <label class="form-label">Password</label>
		    <input type="password" 
		           class="form-control"
		           name="pass"
		           id="password">
		    <div id="passwordError" class="text-danger mt-1"></div>
		    <small class="text-muted">Password must be at least 8 characters long and include both letters and numbers</small>
		  </div>
		  
		  <button type="submit" class="btn btn-primary">Login</button>
		  <a href="index.php" class="link-secondary">Sign Up</a>
		  <a href="forgot-password.php" class="link-secondary float-end">Forgot Password?</a>
		</form>
    </div>
</body>
</html>