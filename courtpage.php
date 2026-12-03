<?php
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

session_start();

if(empty($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$user_id=$_SESSION['user_id'];

if (!empty($_POST['filter_search'])) {
    $filter = $_POST['filter_search'];
} else {
    $filter = "court_name";
}

if (!empty($_POST['search'])) {
    $search = $_POST['search'];
    $sql="SELECT * FROM COURTS WHERE $filter = '$search' ";
} else {
    $sql="SELECT * FROM COURTS ORDER BY court_id DESC";
}

$result = sqlsrv_query($connect, $sql);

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
                <a class="nav-link active" href="main.php">Home</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" aria-current="page" href="courtpage.php">Courts</a>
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

        <div class="card" id="discover_section">
            <div class="card-body">
                <div class="row d-flex justify-content-center">
                <h1 id="discover_text" class="text-center mt-5">Discover Courts</h1>

                <div class="col-md-6 mt-5">
                    <form method="POST">
                        <div class="input-group mb-3">
                            <input type="text" name="search" class="form-control" placeholder="Search courts">
                            <div class="input-group-append">
                                <select name="filter_search" class="form-select rounded-0" aria-label="Default select example">
                                    <option selected value="court_name">Filter by: Name</option>
                                    <option value="loc">Filter by: Location</option>
                                </select>
                                
                            </div>
                        </div>
                    </form>
                </div>

                </div>
            </div>
        </div>

        <div class="courtcards container mt-5">
            <div class="row gap-4">
                <?php while($rows=sqlsrv_fetch_array($result)) {
                    $filepath=$rows['img_filepath'];
                    $title=$rows['court_name'];
                    $description=$rows['description'];
                    $location=$rows['loc'];

                    $start_time = $rows['start_time']->format('h:i A');
                    $end_time = $rows['end_time']->format('h:i A');
                    $court_id=$rows['court_id'];
                    $address=$rows['address'];
                    $rate=$rows['rate'];
                    $contact_info=$rows['contact_info'];

                echo' 
                <div class="card text-center" style="width: 25rem;">
                    <img src="'.$filepath.'" class="card-img-top" style="width: 100%; 
                    object-position: center; height:300px; object-fit: cover;" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">'.$title.'</h5>
                            <p class="card-text">'.$description.'<br>
                            <i>Location: '.$location.'</i></p>

                            <form method="POST" action="bookcourt.php" enctype="multipart/form-data">
                                <input type="hidden" name="court_id" value="'.$court_id.'">
                                <input type="hidden" name="court_name" value="'.$title.'">
                                <input type="hidden" name="loc" value="'.$location.'">
                                <input type="hidden" name="address" value="'.$address.'">
                                <input type="hidden" name="description" value="'.$description.'">
                                <input type="hidden" name="img_filepath" value="'.$filepath.'">
                                <input type="hidden" name="rate" value="'.$rate.'">
                                <input type="hidden" name="contact_info" value="'.$contact_info.'">
                                <input type="hidden" name="start_time" value="'.$start_time.'">
                                <input type="hidden" name="end_time" value="'.$end_time.'">
                                <button type="submit" class="btn btn-primary">Book Court</button>
                            </form>

                        </div>
                </div>';} ?>
            </div>

        </div>
        
                    

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js " integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    </body>
</html>