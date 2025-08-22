<?php
		//4.check login info from users table
		session_start();

		if (isset($_SESSION['user_id'])) {
			//back to index.php
			header("location: index.php");
		}

		include_once "dbconnect.php";

		if (isset($_POST['login'])) {
			$user_email = $_POST['txtEmail'];
			$user_passwd = $_POST['txtPasswd'];
			//SELECT * FROM users WHERE email = '6410510350@psu.ac.th' AND passwd = '12345'
			$SQL = "SELECT * FROM users WHERE email = '" . $user_email ."' AND passwd = '" . md5($user_passwd) . "'";
			$result = mysqli_query($con,$SQL);
			if ($row = mysqli_fetch_array($result)){
				//email & passwd correct --> index.html
				$_SESSION["user_id"] = $row['ID'];
				$_SESSION["user_name"] = $row['name'];
				header("Location: index.php"); 
			} else {
				//email or passwd incorrect
				$err_msg = "E-Mail or password incorrect!";
			}
		}

?>

<!DOCTYPE html>
<html>
<head>
	<title>Eza888 | Login</title>
	<meta content="width=device-width, initial-scale=1.0" name="viewport" >
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
	<link href="login.css" rel="stylesheet">
	<style>
		.center{display: block;
  margin-left: auto;
  margin-right: auto;}
  .fullscreen-block{
  background-color: #212529 ;
  width: 100%;
  height: 100%;}
    </style>
</head>
<body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
<nav class="navbar navbar-expand-lg " data-bs-theme="dark" style="background-color:#0C5995;">
	<div class="container-fluid">
	<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar1" aria-controls="navbar1" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
    </button>
		<!-- add header -->
		<div class="navbar-header">
		<a class="navbar-brand" style="margin: 1; float: none;" href="index.php">
			<img src="Eza888.png" alt="Logo" width="95" height="60" class="d-inline-block">
			Eza888</a>
		</div>
		<div class="collapse navbar-collapse" id="navbar1">
		    <ul class="navbar-nav nav-underline">
				<li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
			</ul>
		</div>
		<!-- menu items -->
		<div class="collapse navbar-collapse w-100 order-3 dual-collapse2" id="navbar1">
			<ul class="nav navbar-nav nav-underline ms-auto">
				<li class="nav-item"><a class="nav-link active" href="login.php">Login</a></li>
				<li class="nav-item"><a class="nav-link" href="register.php">Sign Up</a></li>
				<li class="nav-item"><a class="nav-link" href="admin_login.php">Admin</a></li>
			</ul>
		</div>
	</div>
</nav>
<div class="fullscreen-block  text-white">
<br>
<br>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4 ">
			<div class="card text-bg-secondary mb-3" style="w-100">
  <div class="card-body">
  <main class="form-signin w-100 m-auto">
   <form role="form" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" name="loginform">
    <img class="mb-4" src="Eza888.png" alt="Logo" width="110" height="70">
    <h1 class="h3 mb-3 fw-normal">Login</h1>
	<fieldset>

					<div class="form-group">
						<label for="txtEmail">Email</label>
						<input type="text" name="txtEmail" placeholder="Your Email" required class="form-control" />
					</div>

					<div class="form-group">
						<label for="txtPasswd">Password</label>
						<input type="password" name="txtPasswd" placeholder="Your Password" required class="form-control" />
					</div>
					<br>
					<div class="form-group">
						<input type="submit" name="login" value="Login" class="btn btn-primary" />
					</div>
	</fieldset>
	<span style='color:red;font-weight:450'>
	    <?php 
			if (isset($err_msg)) { 
				echo $err_msg;
			} 
		?>
	</span>
    <p class="mt-5 mb-3 text-body-secondary">New User? <a class="text-white" href="register.php">Sign Up Here!</a></p>
   </form>
  </main>
  </div>
</div>
		</div>
	</div>
</div>

</div>

</body>
</html>
