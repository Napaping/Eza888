<?php
		session_start();
		include_once 'dbconnect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eza888 | Home</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
  <style>
		.center{display: block;
  margin-left: auto;
  margin-right: auto;}
  .fullscreen-block{
  background-color: #212529 ;
  width: 100vw;
  height: 90vh;}
    </style>
	</head>
<body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <nav class="navbar navbar-expand-lg " data-bs-theme="dark" style="background-color:#0C5995;">
        <div class="container-fluid">
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar1" aria-controls="navbar1" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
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
          <div class="collapse navbar-collapse w-100 order-3 dual-collapse2" id="navbar1">
            <ul class="nav navbar-nav  nav-underline ms-auto">
				<!--6.if already logged in, change menu items -->
				<?php if (isset($_SESSION['user_id'])) { ?>
						<li class="nav-item"><a class="nav-link">Signed in as <?php echo $_SESSION['user_name'];?></a></li>
						<li class="nav-item"><a class="nav-link" href='logout.php'>Sign Out</a></li>
				<?php } else { ?>
						<li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
					    <li class="nav-item"><a class="nav-link" href="register.php">Sign Up</a></li>
					    <li class="nav-item"><a class="nav-link" href="admin_login.php">Admin</a></li>
				<?php } ?>

			</ul>
          </div>
        </div>
      </nav>
      
	  <div class="p-3  bg-dark  text-white">
	  	<?php if (isset($_SESSION['user_id'])) { ?>
      <br>
			<h1 style="text-align:center;">Welcome to Eza888 !!!</h1>
      <h3 style="text-align:center;">User : <?php echo $_SESSION['user_name'];?></h3><br>
			<div class="container">
    <div class="row justify-content-center gy-3">
        <div class="col-md-4">
         <div class="card text-dark bg-light mb-3" style="width: 18rem;">
           <img src="Piano.png" class="card-img-top" alt="...">
           <div class="card-body">
           <h4 class="card-title">Cool Piano</h4>
           <p class="card-text">Piano Game for Cool people</p>
		   <a href="Cool_Piano\piano.html" class="btn btn-primary">Play Now!</a>
           </div>
         </div>
         <br><br><br><br><br>
        </div>
        <div class="col-md-4">
        <div class="card text-dark bg-light mb-3" style="width: 18rem;">
           <img src="Coolman.png" class="card-img-top" alt="...">
           <div class="card-body">
           <h4 class="card-title">Flappy Coolman</h4>
           <p class="card-text">Flappy Coolman for Cool people</p>
           <a href="Flappy.html" class="btn btn-primary">Play Now!</a>
           </div>
         </div>
         <br><br><br><br><br>
        </div>
        <div class="col-md-4">
        <div class="card text-dark bg-light mb-3" style="width: 18rem;">
           <img src="luckpoint.png" class="card-img-top" alt="...">
           <div class="card-body">
           <h4 class="card-title">Lucky Point</h4>
           <p class="card-text">Lucky game for Cool people</p>
           <a href="Lucky_Coolman\luckycoolman.html" class="btn btn-primary">Play Now!</a>
           </div>
         </div>
         <br><br><br><br><br>
        </div>
    </div>
</div>
	 	<?php } else { ?>
      
      <div class=" p-3  bg-dark  text-white">
      <br><br>
      <div><img src="Eza888.png"  width="250" height="160" class="center"></div><br>
			<h1 style="text-align:center;">Eza888</h1>
      <br>
      <h3 style="text-align:center;">Meet 3 games that you need to try.</h3>
      <br><br>
      <div class="text-center"><a href="login.php" class="btn btn-primary btn-lg">Get Start!!!</a></div>
      <h1></h1>
      <br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
		<?php } ?>
	  </div>
    </div>
</body>
</html>