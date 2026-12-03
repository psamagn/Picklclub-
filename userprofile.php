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

$sql="SELECT * FROM USERS WHERE user_id=$user_id";
$result=sqlsrv_query($connect, $sql);
$user=sqlsrv_fetch_array($result);

if(!$user) {
    session_destroy();
    header("Location: login.html");
    exit;
}

$full_name = $user['full_name'];
$email = $user['email'];
$skill_level=$user['skill_level'];
$bio=$user['bio'];
$preference=$user['preference'];
$filepath=$user['img_filepath'];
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
            <a class="navbar-brand" href="main.php">PICKLECLUB</a>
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
            </ul>
            <span class="navbar-brand d-none d-lg-inline-block invisible" aria-hidden="true">PICKLECLUB</span>
            </div>
        </div>
        </nav>

        <div class="container mt-5 mb-5">

            <h2>My Profile</h2>
            <hr>

            <div class="row">
                <div class="col-md-2">
                    <?php if($filepath != "") { ?>
                        <img src="<?php echo $filepath; ?>" class="img-fluid rounded-circle">
                    <?php } ?>
                </div>
                <div class="col-md-10">
                    <h4><?php echo $full_name; ?></h4>
                    <p class="mb-1">Email: <?php echo $email; ?></p>
                    <p class="mb-1">Skill Level: <?php echo $skill_level; ?></p>
                    <p class="mb-1">Preference: <?php echo $preference; ?></p>
                    <p class="mb-1"><?php echo $bio; ?></p>
                </div>
            </div>

            <h2 class="mt-5">Upcoming Bookings</h2>
            <hr>

            <div class="row">
                <div class="col-md-6">
                    <h5>Reserved Courts</h5>

                    <ul class="list-group">
                    <?php
                    $sql2="SELECT COURTS.court_name, COURTS.loc, COURT_BOOKINGS.start_time, COURT_BOOKINGS.end_time FROM COURT_BOOKINGS 
                    INNER JOIN COURTS ON COURT_BOOKINGS.court_id=COURTS.court_id WHERE COURT_BOOKINGS.acc_id=$user_id AND COURT_BOOKINGS.end_time > GETDATE() 
                    ORDER BY COURT_BOOKINGS.start_time ASC";
                    $result2=sqlsrv_query($connect, $sql2);

                    $count=0;
                    while($rows=sqlsrv_fetch_array($result2)) {
                        $count++;
                        echo "<li class='list-group-item'>";
                        echo "<b>".$rows['court_name']."</b> (".$rows['loc'].")<br>";
                        echo $rows['start_time']->format('F d, Y')."<br>";
                        echo "</li>";
                    }

                    if($count==0) {
                        echo "<li class='list-group-item'>No upcoming court bookings.</li>";
                    }
                    ?>
                    </ul>
                </div>

                <div class="col-md-6">
                    <h5>Joined Open Plays</h5>

                    <ul class="list-group">
                    <?php
                    $sql3="SELECT OPEN_PLAY.title, OPEN_PLAY.start_time, OPEN_PLAY.end_time, OPEN_BOOKINGS.no_of_slots, OPEN_BOOKINGS.price FROM OPEN_BOOKINGS 
                    INNER JOIN OPEN_PLAY ON OPEN_BOOKINGS.session_id=OPEN_PLAY.session_id WHERE OPEN_BOOKINGS.user_id=$user_id AND OPEN_PLAY.end_time > GETDATE() 
                    ORDER BY OPEN_PLAY.start_time ASC";
                    $result3=sqlsrv_query($connect, $sql3);

                    $count=0;
                    while($rows=sqlsrv_fetch_array($result3)) {
                        $count++;
                        echo "<li class='list-group-item'>";
                        echo "<b>".$rows['title']."</b><br>";
                        echo $rows['start_time']->format('F d, Y')."<br>";
                        echo "</li>";
                    }

                    if($count==0) {
                        echo "<li class='list-group-item'>None</li>";
                    }
                    ?>
                    </ul>
                </div>
            </div>
            <h2 class="mt-5">Past Activity</h2>
                <hr>

                <?php
                $sql4="SELECT COURTS.court_name, RECEIPT.amount FROM COURT_BOOKINGS, COURTS, RECEIPT 
                WHERE COURT_BOOKINGS.court_id=COURTS.court_id AND COURT_BOOKINGS.booking_id=RECEIPT.booking_id 
                AND COURT_BOOKINGS.acc_id=$user_id AND COURT_BOOKINGS.end_time <= GETDATE() ORDER BY COURT_BOOKINGS.end_time DESC";
                $result4=sqlsrv_query($connect, $sql4);

                while($rows=sqlsrv_fetch_array($result4)) {
                    echo "<p>".$rows['court_name']." - Php ".$rows['amount']."</p>";
                }

                $sql5="SELECT OPEN_PLAY.title, RECEIPT.amount FROM OPEN_BOOKINGS, OPEN_PLAY, RECEIPT 
                WHERE OPEN_BOOKINGS.session_id=OPEN_PLAY.session_id AND OPEN_BOOKINGS.play_booking_id=RECEIPT.play_boooking_id 
                AND OPEN_BOOKINGS.user_id=$user_id AND OPEN_PLAY.end_time <= GETDATE() ORDER BY OPEN_PLAY.end_time DESC";
                $result5=sqlsrv_query($connect, $sql5);

                while($rows=sqlsrv_fetch_array($result5)) {
                    echo "<p>".$rows['title']." - Php ".$rows['amount']."</p>";
                }
                ?>

        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js " integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    </body>
</html>