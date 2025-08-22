<?php
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header("Location: admin_login.php");
    }
    //9.fetch and delete record
    include_once 'dbconnect.php';

    // fetch records
    $SQL = 'SELECT * FROM users order by ID DESC';
    $result = mysqli_query($con, $SQL);
    $query = $con->query("SELECT gender,COUNT(gender) as genderratio FROM `users` group by gender;");
    foreach($query as $data){
        $gender[] = $data["gender"];
        $genderratio[] = $data["genderratio"];
    }
    $query2 = $con->query("SELECT career,COUNT(career) as amount FROM `users` group by career;");
    foreach($query2 as $data2){
        $career[] = $data2["career"];
        $amount[] = $data2["amount"];
    }
    //display record number
    $cnt = 1;
    // delete record
    if (isset($_GET['user_id'])) {
        $SQL = "DELETE FROM users WHERE ID = " . $_GET['user_id'];
        mysqli_query($con, $SQL);
        header("Location: show_user.php");
    }
    
 ?>

 <!DOCTYPE html>
 <html>
 <head>
     <meta content="width=device-width, initial-scale=1.0" name="viewport" >
     <title>Eza888 Admin | Users</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
     <style>
        canvas{
            padding: 0;
    margin: auto;
    display: block;
width:350px !important;
height:350px !important;

}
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
<div class="fullscreen-block text-white">
 <div class="container">
     <div class="row">
         <div class="col-xs-8 col-xs-offset-2">
            <br>
            <br>
             <legend>Show All Users</legend>
            <br><br>    
            <div class="table-responsive">
             <table class="table table-bordered table-hover">
                 <thead class="table-secondary">
                     <tr>
                         <th>No.</th>
                         <th>User Name</th>
                         <th>E-Mail</th>
                         <th>Gender</th>
                         <th>Career</th>
                         <th>Password</th>
                         <th colspan="2" style="text-align:center">Actions</th>
                     </tr>
                 </thead>
                 <tbody class="table-light">
                <!--10.show all users in this part of table -->
                <?php 
                    while ($row = mysqli_fetch_array($result)) { ?>
                    <tr>
                        <td><?php echo $cnt++; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['gender']; ?></td>
                        <td><?php echo $row['career']; ?></td>
                        <td><?php echo $row['passwd']; ?></td>
                        <td><a href='#'onclick="update_user(<?php echo $row['ID']; ?>)"><svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512"><!--! Font Awesome Free 6.4.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. --><path d="M410.3 231l11.3-11.3-33.9-33.9-62.1-62.1L291.7 89.8l-11.3 11.3-22.6 22.6L58.6 322.9c-10.4 10.4-18 23.3-22.2 37.4L1 480.7c-2.5 8.4-.2 17.5 6.1 23.7s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L387.7 253.7 410.3 231zM160 399.4l-9.1 22.7c-4 3.1-8.5 5.4-13.3 6.9L59.4 452l23-78.1c1.4-4.9 3.8-9.4 6.9-13.3l22.7-9.1v32c0 8.8 7.2 16 16 16h32zM362.7 18.7L348.3 33.2 325.7 55.8 314.3 67.1l33.9 33.9 62.1 62.1 33.9 33.9 11.3-11.3 22.6-22.6 14.5-14.5c25-25 25-65.5 0-90.5L453.3 18.7c-25-25-65.5-25-90.5 0zm-47.4 168l-144 144c-6.2 6.2-16.4 6.2-22.6 0s-6.2-16.4 0-22.6l144-144c6.2-6.2 16.4-6.2 22.6 0s6.2 16.4 0 22.6z"/></svg> Edit</a></td>
                        <td><a href='#' onclick = "delete_user(<?php echo $row ['ID']; ?>)"><svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 448 512"><!--! Font Awesome Free 6.4.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. --><path d="M135.2 17.7L128 32H32C14.3 32 0 46.3 0 64S14.3 96 32 96H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H320l-7.2-14.3C307.4 6.8 296.3 0 284.2 0H163.8c-12.1 0-23.2 6.8-28.6 17.7zM416 128H32L53.2 467c1.6 25.3 22.6 45 47.9 45H346.9c25.3 0 46.3-19.7 47.9-45L416 128z"/></svg> Delete</a></td>
                    </tr>
                <?php } ?>
                </tbody>
             </table>
            </div>
            <!--12.display number of records -->
            <span class="panel-footer"><?php echo $cnt-1 . " record(s) found.";?></span>
            
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4 ">
			<div class="card text-bg-light mb-3" style="w-100">
                <div class="card-body">
    <h1 style="text-align:center;">Gender Ratio</h1>
    <canvas id="myChart"></canvas>
    </div>
    </div>
    </div>
    <div class="col-md-4 ">
			<div class="card text-bg-light mb-3" style="w-100">
                <div class="card-body">
                <h1 style="text-align:center;">Number of Career</h1>
    <canvas id="myChart2"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
  
 <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  
 <script>
    const ctx = document.getElementById('myChart');
  
    new Chart(ctx, {
      type: 'pie',
      data: {
        labels: <?php echo json_encode($gender) ?>,
        datasets: [{
          label:'Gender Ratio',
          data: <?php echo json_encode($genderratio) ?>,
          backgroundColor: ['#E708EE ','#8C0BF1 ','#0866EE ','#68636C '],
          borderColor: ['#E708EE ','#8C0BF1 ','#0866EE  ','#68636C '],
          borderWidth: 1
        }]
      },
      options: {
    responsive: true,
    scales: {
        yAxes: [{
            ticks: {
                beginAtZero:true
            }
        }]
    }
}
    });
 </script>

  
 <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  
 <script>
    const ctx1 = document.getElementById('myChart2');
  
    new Chart(ctx1, {
      type: 'doughnut',
      data: {
        labels: <?php echo json_encode($career) ?>,
        datasets: [{
          label:'Number of Career',
          data: <?php echo json_encode($amount) ?>,
          backgroundColor: ['#0C98EE ','#0CC926 ','#E90D7B ','#F58D07 ','#C3F605','#C04DF2 ','#0FB592 ',"#891A6D ","#76445C "],
          borderColor: ['#0C98EE ','#0CC926 ','#E90D7B ','#F58D07 ','#C3F605','#C04DF2 ','#0FB592 ',"#891A6D ","#76445C "],
          borderWidth: 1
        }]
      },
      options: {
    responsive: true,
    scales: {
        yAxes: [{
            ticks: {
                beginAtZero:true
            }
        }]
    }
}
    });
 </script>
         </div>
     </div>
 </div>
 </div>
 <!--11.JavaScript for edit and delete actions -->
 <script>
    //delete user
    function delete_user(id){
        if (confirm("Are you sure to delete this user?")) {
            window.location.href = "show_user.php?user_id=" + id;
        }
    }
    //edit user
    function update_user(id) {
        window.location.href = "update_user.php?user_id=" + id;
    }
 </script>


 </body>
 </html>
