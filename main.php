<?php
session_start();

if(empty($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$user_id=$_SESSION['user_id'];

$servername="LAPTOP-HM55BJRK\SQLEXPRESS";
$connectionOptions= [
    "database"=>"PICKLECLUB",
    "Uid"=>"",
    "PWD"=>""
];

$connect=sqlsrv_connect($servername, $connectionOptions);
if($connect==false) {
    die(print_r(sqlsrv_errors(), true));
}
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
        <link rel="stylesheet" href="style.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Contrail+One&display=swap" rel="stylesheet">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Anton&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter+Tight:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    </head>
    <body>
        <nav class="navbar sticky-top navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">PICKLECLUB</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                <a class="nav-link" aria-current="page" href="main.php">Home</a>
                </li>
                <li class="nav-item">
                <a class="nav-link active" href="courtpage.php">Courts</a>
                </li>
                <li class="nav-item">
                <a class="nav-link active" href="openplay.php">Open plays</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="userprofile.php">Profile</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="logout.php">Logout</a>
                </li>
            </ul>
            <span class="navbar-brand d-none d-lg-inline-block invisible" aria-hidden="true">PICKLECLUB</span>
            </div>
        </div>
        </nav>

       <header class="bg-primary d-flex align-items-center justify-content-center text-center pt-3"
       style="background-image: url('images/homecourt.png');
               background-size: cover;
               background-position: center;
               background-repeat: no-repeat;
               min-height: 100vh;">

        <div class="headmask"></div>       
        <div class="container-fluid position-relative">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <h1 class="webname">
                        PICKLECLUB
                    </h1>
                    <p class="headp">Court booking made hassle free.</p>
                </div>

            </div>
        </div>
       </header>

       <section id="option_tab" class="mt-5">
        <div class="row mt-5 mb-5">
            <h1 class="text-center">JOIN IN ON THE FUN</h1>
        </div>
        <div class="row mt-5">
            <div class="col-md-6">
                <div class="card text-center mx-auto" style="width: 35rem;">
                <img src="images/crtspage.jpg" class="card-img-top" alt="Courts">
                <div class="card-body">
                    <h5 class="card-title">COURTS</h5>
                    <p class="card-text">Browse all available courts and make bookings.</p>
                    <a href="courtpage.php" class="btn btn-primary">View Courts</a>
                </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card text-center mx-auto" style="width: 35rem;">
                <img src="images/openplayspage.jpg" class="card-img-top" alt="Open Plays">
                <div class="card-body">
                    <h5 class="card-title">OPEN PLAYS</h5>
                    <p class="card-text">Join other players, hone in your skills, and compete.</p>
                    <a href="openplay.php" class="btn btn-primary">View Open Plays</a>
                </div>
                </div>
            </div>

        </div>

       </section>

       <section id="manage">
            <div class="row mt-5">
                <div class="col-md-12 mt-5 mb-5">
                    <div class="card text-center mx-auto" style="width: 80rem; height: 400px;">
                    <div class="card-body d-flex flex-column justify-content-center align-items-center">
                        <i><h1 class="manage_text">MANAGE YOUR BOOKINGS</h1></i>
                        <h2 class="manage_texth2">Made easier with PickleClub</h2>
                        <a href="userprofile.php" class="btn btn-primary">Manage Bookings</a>
                    </div>
                    </div>
                </div>

            </div>
       </section>

       <section class="footer_section">
  <footer class="bg-body-tertiary text-center text-md-start">
    <div class="container p-4">
      <div class="row">
        <div class="col-lg-6 col-md-12 mb-4 mb-md-0">
          <h5 class="text-uppercase">PICKLECLUB</h5>

          <p>
            Reach us through our email: picklehubinquiries@gmail.com
          </p>
        
    <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.05);">
      © 2026 Copyright PickleClub
    </div>
  </footer>
</section>
        
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js " integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    </body>
</html>