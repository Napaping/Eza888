<?php
	session_start();
	//13.display old info and update into users table
	
    include_once 'dbconnect.php';

	//fetch existing record
	if (isset($_GET['user_id'])) {
		$SQL = "SELECT * FROM users WHERE ID = " . $_GET['user_id'];
		$result = mysqli_query($con, $SQL);
		$row = mysqli_fetch_array($result);
	}

	if (isset($_POST['update'])) {
		$user_id  = $_POST['id'];
		$user_name = $_POST['txtName'];
		$user_email = $_POST['txtEmail'];
		$user_gender = $_POST['txtGender'];
		$user_career = $_POST['txtCareer'];
		$user_passwd = $_POST["txtPassword"];
		$user_cpassword = $_POST['txtCPassword'];
	
	//validate data before updating
	$chk_error = false;
	if (!preg_match_all("/^[a-zA-Z]+$/", $user_name)) {
		$chk_error =true;
		$err_msg = "Name must match contain only alphabets and space";
	}

	//validate e-mail
	if (!filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
		$chk_error = true;
		$err_msg = "Please enter valid e-mail";
	}

	//validate gender
	if(isset($_POST['submit'])){
		if(!empty($_POST['txtGender'])) {
			  $selected = $_POST['txtGender'];
			  echo 'You have chosen: ' . $selected;
			} else {
		  echo 'Please select the value.';
			}
			  }

	//validate career
	if(isset($_POST['submit'])){
		if(!empty($_POST['txtCareer'])) {
			$selected = $_POST['txtCareer'];
			echo 'You have chosen: ' . $selected;
			} else {
			echo 'Please select the value.';
				}
				}

	//validate password
	if (strlen($user_passwd) < 6 ) {
		$chk_error = true;
		$err_msg = "Password must be minimum of 6 characters";
	}

	//validate password and confirm password
	if ($user_passwd != $user_cpassword) {
		$chk_error = true;
		$err_msg = "Passwords don't match!";
	}

	if ($chk_error == false) {
		$SQL_Update = "UPDATE users SET name = '" . $user_name . "', email = '" . $user_email . "', gender = '" . $user_gender . "', career = '" . $user_career . "', passwd = '" . md5($user_passwd) . "' WHERE ID = " . $user_id;
		if (mysqli_query($con, $SQL_Update)) {
			$success_msg = "Updated successfilly.";
			header("Location: show_user.php");
		} else {
			$err_msg = "Updated error!";
		}
	}
}

?>

<!DOCTYPE html>
<html>
<head>
	<title>Eza88 | Update User</title>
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
			<?php if (isset($_SESSION["user_id"])) {?>
                <li class="nav-item"><a class="nav-link">Sign in as <?php echo $_SESSION["user_name"]; ?></a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Sign Out</a></li>
			<?php } else { ?>
     			<li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
     			<li class="nav-item"><a class="nav-link" href="register.php">Sign Up</a></li>
     			<li class="nav-item"><a class="nav-link active" href="admin_login.php">Admin</a></li>
            <?php } ?>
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
				  <form role="form" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" name="updateform">
				<fieldset>
					<legend>Update User</legend>

					<!--14.display old info in text field -->
					<div class="form-group">
						<input type="hidden" name="id" value="<?php echo $row['ID']; ?>" />
						<label for="txtName">Name</label>
						<input type="text" name="txtName" placeholder="Enter Full Name" required value="<?php echo $row['name']; ?>" class="form-control" />
					</div>

					<div class="form-group">
						<label for="txtEmail">Email</label>
						<input type="text" name="txtEmail" placeholder="Email" required value="<?php echo $row['email']; ?>" class="form-control" />
					</div>

					<div class="form-group">
						<label for="txtGender">Gender</label>
						<select name="txtGender" id="txtGender" required class="form-control">
            			<option type="text" name="txtGender" id="txtGender"   value="<?php echo $row['gender']; ?>" selected><?php echo $row['gender']; ?></option>
            			<option  name="txtGender" id="txtGender"   value="Male">Male</option>
						<option type="text" name="txtGender" id="txtGender"  required value="Female">Female</option>
						<option type="text" name="txtGender" id="txtGender"  required value="LGBTQIA+">LGBTQIA+</option>
						<option type="text" name="txtGender" id="txtGender"  required value="N/A">N/A</option>
						</select>
					</div>

					<div class="form-group">
						<label for="txtCareer">Career</label>
						<select name="txtCareer" id="txtCareer" required class="form-control">
            			<option type="text" name="txtCareer" id="txtCareer" value="<?php echo $row['career']; ?>" selected><?php echo $row['career']; ?></option>
            			<option  name="txtCareer" id="txtCareer"  value="Student">Student</option>
						<option type="text" name="txtCareer" id="txtCareer"  value="Teacher">Teacher</option>
						<option type="text" name="txtCareer" id="txtCareer" required value="Doctor">Doctor</option>
						<option type="text" name="txtCareer" id="txtCareer" required value="Engineer">Engineer</option>
						<option type="text" name="txtCareer" id="txtCareer" required value="Programmer">Programmer</option>
						<option type="text" name="txtCareer" id="txtCareer" required value="Lawyer">Lawyer</option>
						<option type="text" name="txtCareer" id="txtCareer" required value="Accountant">Accountant</option>
						<option type="text" name="txtCareer" id="txtCareer" required value="Scientist">Scientist</option>
						<option type="text" name="txtCareer" id="txtCareer" required value="Other">Other</option>
						</select>
					</div>

					<div class="form-group">
						<label for="txtPassword">Password</label>
						<input type="password" name="txtPassword" placeholder="Password" required class="form-control" />
					</div>

					<div class="form-group">
						<label for="txtCPassword">Confirm Password</label>
						<input type="password" name="txtCPassword" placeholder="Confirm Password" required class="form-control" />
					</div>
					<br>
					<div class="form-group">
						<input type="submit" name="update" value="Update" class="btn btn-primary" />
					</div>
				</fieldset>
				<span style='color:red;font-weight:450'>
	    			<?php 
						if (isset($err_msg)) { 
							echo $err_msg;
						} 
					?>
				</span>
			</form>
				  </main>
				</div>
			</div>
		</div>
	</div>
</div><br>
</div>
</body>
</html>
