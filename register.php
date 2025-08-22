<?php
		//2.save regist info into database

		include_once "dbconnect.php";

		//set inital error flag as false
		$chk_error = false;
		// check if form is submitted
		if (isset($_POST['signup'])) {
			$user_name = $_POST['txtName'];
			$user_email = $_POST['txtEmail'];
			$user_gender = $_POST['txtGender'];
			$user_career = $_POST['txtCareer'];
			$user_passwd = $_POST['txtPassword'];
			$user_cpassword = $_POST['txtCPassword'];

			//validate user name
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
				$err_msg = "Passwords don't match";
			}

			//insert into users table
			if ($chk_error == false) {
				//INSERT INTO users (name, email, passwd) VALUES('John',"john@gmail.com,'ddfdddfdfgdf')
				$SQL = "INSERT INTO users(name, email, gender, career, passwd) VALUES('" . $user_name . "','" . $user_email . "','" . $user_gender . "','" . $user_career . "','" . md5($user_passwd) . "')";
				//execute sql insert command
				if (mysqli_query($con, $SQL)) {
					//insert success
					$success_msg = "Successfully registered. <a class='text-white' href='login.php'>Click here to login</a>";
				}else {
					//insert error
					$chk_error = true;
					$err_msg = "Insert error! Please contact admin.";
				}
			}
		}

?>

<!DOCTYPE html>
<html>
<head>
	<title>Eza888 | Sign up</title>
	<meta content="width=device-width, initial-scale=1.0" name="viewport" >
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
	<link href="login.css" rel="stylesheet">
	<style>
		.center{display: block;
  margin-left: auto;
  margin-right: auto;}
  .fullscreen-block{
  background-color: #212529 ;
  width: 100vw;
  height: 110vh;}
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
				<li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
				<li class="nav-item"><a class="nav-link active" href="register.php">Sign Up</a></li>
				<li class="nav-item"><a class="nav-link" href="admin_login.php">Admin</a></li>
			</ul>
		</div>
	</div>
</nav>

<div class="p-3  bg-dark  text-white">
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
    <h1 class="h3 mb-3 fw-normal">Sign up</h1>
	<fieldset>
					<div class="form-group">
						<label for="txtName">Name</label>
						<input type="text" name="txtName" placeholder="Enter Full Name" required value="" class="form-control" maxlength = "30"/>
					</div>

					<div class="form-group">
						<label for="txtEmail">Email</label>
						<input type="email" name="txtEmail" placeholder="Email" required value="" class="form-control" maxlength = "30"/>
					</div>

					<div class="form-group">
						<label for="txtGender">Gender</label>
						<select name="txtGender" id="txtGender" required class="form-control">
            			<option type="text" name="txtGender" id="txtGender"   value="" disabled selected>Select Gender</option>
            			<option  name="txtGender" id="txtGender"   value="Male">Male</option>
						<option type="text" name="txtGender" id="txtGender"  required value="Female">Female</option>
						<option type="text" name="txtGender" id="txtGender"  required value="LGBTQIA+">LGBTQIA+</option>
						<option type="text" name="txtGender" id="txtGender"  required value="N/A">N/A</option>
						</select>
					</div>

					<div class="form-group">
						<label for="txtCareer">Career</label>
						<select name="txtCareer" id="txtCareer" required class="form-control">
            			<option type="text" name="txtCareer" id="txtCareer" value="" disabled selected>Select Career</option>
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
						<input type="password" name="txtPassword" placeholder="Password" required class="form-control" maxlength = "12"/>
					</div>

					<div class="form-group">
						<label for="txtCPassword">Confirm Password</label>
						<input type="password" name="txtCPassword" placeholder="Confirm Password" required class="form-control" maxlength = "12"/>
					</div>
					<br>
					<div class="form-group">
						<input type="submit" name="signup" value="Sign Up" class="btn btn-primary" />
					</div>
	</fieldset>
	<?php
		if ($chk_error) {
			echo "<span style='color:red;font-weight:450'>". $err_msg."</span>";
		} else {
			if(isset($success_msg)) {
			echo "<span style='color:#37CA04;font-weight:450'>".$success_msg."</span>";
			}
		}
	?>
    <p class="mt-5 mb-3 text-body-secondary">Already Registered? <a class="text-white" href="login.php">Login Here!</a></p>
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
