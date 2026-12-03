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

date_default_timezone_set('Asia/Manila');

$minDate=date('Y-m-d');
$maxDate=date('Y-m-d', strtotime('+30 days'));

if(empty($_POST['court_id'])) {
    header("Location: courtpage.php");
    exit;
}

$court_id=$_POST['court_id'];

$sql="SELECT * FROM COURTS WHERE court_id=?";
$result=sqlsrv_query($connect, $sql, [$court_id]);

if($result==false) {
    die(print_r(sqlsrv_errors(), true));
}

$rows=sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);

if(!$rows) {
    die("Court not found.");
}

$title=htmlspecialchars($rows['court_name']);
$location=htmlspecialchars($rows['loc']);
$address=htmlspecialchars($rows['address']);
$description=htmlspecialchars($rows['description']);
$filepath=htmlspecialchars($rows['img_filepath']);
$rate=$rows['rate'];
$contact_info=$rows['contact_info'];
if(!empty($_POST['booking_date'])) {
    $booking_date=$_POST['booking_date'];
} else {
    $booking_date=$minDate;
}

$selected_date=DateTime::createFromFormat('!Y-m-d', $booking_date);
if(!$selected_date ||
   $selected_date->format('Y-m-d')!=$booking_date ||
   $booking_date < $minDate ||
   $booking_date > $maxDate) {
    die("Invalid booking date.");
}
$start_time=new DateTime(
    $booking_date.' '.$rows['start_time']->format('H:i:s')
);
$end_time=new DateTime(
    $booking_date.' '.$rows['end_time']->format('H:i:s')
);
$period=new DatePeriod(
    $start_time,
    new DateInterval('PT1H'),
    $end_time
);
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
                <a class="nav-link active" aria-current="page" href="main.php">Home</a>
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

    <div class="row mt-5">
        <div class="col-md-6 d-flex justify-content-center">
            <?php
            echo'
            <img src="'.$filepath.'" class="bookingimg img-thumbnail">';
            ?>
        </div>

        <div class="col-md-5">
            <?php
            echo'
            <h1>'.$title.'</h1>
            <h3 class="bookcourt_text"><i>'.$location.' <br> '.$address.'</i></h3>
            <p>'.$description.'</p><br><br>

            <div class="row">
                <h3>Php'.$rate.'</h3>
            </div>
            ';?>

            <form method="POST" action="bookcourt.php">

    <input type="hidden" name="court_id" value="<?= $court_id ?>">

    <label>Select a date</label>

    <input type="date" name="booking_date" class="form-control"
        min="<?= $minDate ?>"
        max="<?= $maxDate ?>"
        value="<?= $booking_date ?>"
        onchange="this.form.submit()" required>

</form>

<form method="POST" action="book.php" class="mt-3">

    <input type="hidden" name="court_id" value="<?= $court_id ?>">
    <input type="hidden" name="booking_date" value="<?= $booking_date ?>">

    <label>Select a time slot</label>

    <select name="timeslot" class="form-select" required>

        <option value="" disabled selected>Choose a time</option>

        <?php
        foreach($period as $time) {

            $slot_end=clone $time;
            $slot_end->modify('+1 hour');

            if($slot_end > $end_time) {
                continue;
            }

            $start=$time->format('Y-m-d H:i:s');
            $end=$slot_end->format('Y-m-d H:i:s');

            $sql="SELECT booking_id FROM COURT_BOOKINGS
                  WHERE court_id=?
                  AND start_time < ?
                  AND end_time > ?

                  UNION ALL

                  SELECT block_id FROM BLOCKOUT
                  WHERE court_id=? AND date=?";

            $result=sqlsrv_query($connect, $sql,
                [$court_id, $end, $start, $court_id, $booking_date]);

            if($result==false) {
                die(print_r(sqlsrv_errors(), true));
            }

            $label=$time->format('h:i A');

            if(sqlsrv_has_rows($result) || $time < new DateTime()) {
                echo '<option disabled>'.$label.' (Unavailable)</option>';
            } else {
                echo '<option value="'.$time->format('H:i:s').'">'.$label.'</option>';
            }
        }
        ?>

    </select>

    <button type="submit" class="btn btn-primary mt-3">Book</button>

</form>

        </div>
    </div>

    
        
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js " integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    </body>
</html>