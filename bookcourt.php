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

$minimum=date('Y-m-d');
$after30days=strtotime('+30 days');
$maximum=date('Y-m-d', $after30days);

if(empty($_POST['court_id'])) {
    header("Location: courtpage.php");
    exit;
}

$court_id=$_POST['court_id'];

$sql2="SELECT * FROM COURTS WHERE court_id=$court_id";
$result2=sqlsrv_query($connect, $sql2);

if($result2==false) {
    die(print_r(sqlsrv_errors(), true));
}

$rows=sqlsrv_fetch_array($result2);

if(empty($rows)) {
    die("Court not found.");
}

$court_id=$rows['court_id'];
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
    $booking_date=$minimum;
}
$selected_date=strtotime($booking_date);
if($selected_date==false) {
    die("Invalid booking date.");
}

$valid_date=date('Y-m-d', $selected_date);
if($valid_date!=$booking_date) {
    die("Invalid booking date.");
}

if($booking_date < $minimum || $booking_date > $maximum) {
    die("Invalid booking date.");
}

$start=$rows['start_time']->format('H:i:s');
$end=$rows['end_time']->format('H:i:s');

$start_time=strtotime($booking_date." ".$start);
$end_time=strtotime($booking_date." ".$end);

$current_time=time();

$sql4="SELECT * FROM BLOCKOUT WHERE court_id=$court_id AND date='$booking_date'";
$result4=sqlsrv_query($connect, $sql4);

if($result4==false) {
    die(print_r(sqlsrv_errors(), true));
}

$blocked=sqlsrv_has_rows($result4);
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
        <link href="https://fonts.googleapis.com/css2?family=Anton&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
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
                <img src="<?php echo $filepath; ?>" class="bookingimg img-thumbnail">
            </div>
            <div class="col-md-5">
                <h1><?php echo $title; ?></h1>
                <h3 class="bookcourt_text">
                    <i>
                        <?php echo $location; ?>
                        <br>
                        <?php echo $address; ?>
                    </i>
                </h3>
                <p><?php echo $description; ?></p>
                <br><br>
                <div class="row">
                    <h3>Php<?php echo $rate; ?></h3>
                </div>

                <form method="POST" action="bookcourt.php">
                    <input type="hidden" name="court_id" value="<?php echo $court_id; ?>">
                    <label>Select a date</label>
                    <input type="date" name="booking_date" class="form-control" min="<?php echo $minimum; ?>" max="<?php echo $maximum; ?>" value="<?php echo $booking_date; ?>" onchange="this.form.submit()" required>
                </form>

                <form method="POST" action="book.php" class="mt-3">
                    <input type="hidden" name="court_id" value="<?php echo $court_id; ?>">
                    <input type="hidden" name="booking_date" value="<?php echo $booking_date; ?>">
                    <label>Select a time slot</label>
                    <select name="timeslot" class="form-select" required>
                        <option value="" disabled selected>Choose a time</option>
                        <?php
                        for($time=$start_time; $time+3600<=$end_time; $time=$time+3600) {
                            $slot_start=date('Y-m-d H:i:s', $time);
                            $slot_end=date('Y-m-d H:i:s', $time+3600);

                            $sql3="SELECT * FROM COURT_BOOKINGS WHERE court_id=$court_id AND start_time < '$slot_end' AND end_time > '$slot_start'";
                            $result3=sqlsrv_query($connect, $sql3);

                            if($result3==false) {
                                die(print_r(sqlsrv_errors(), true));
                            }

                            $booked=sqlsrv_has_rows($result3);
                            $label=date('h:i A', $time);
                            $value=date('H:i:s', $time);

                            if($blocked) {
                                echo '<option disabled>'.$label.' (Unavailable)</option>';
                            }
                            else if($booked) {
                                echo '<option disabled>'.$label.' (Unavailable)</option>';
                            }
                            else if($time < $current_time) {
                                echo '<option disabled>'.$label.' (Unavailable)</option>';
                            }
                            else {
                                echo '<option value="'.$value.'">'.$label.'</option>';
                            }
                        }
                        ?>
                    </select>
                    <button type="submit" class="btn btn-primary mt-3">Book</button>
                </form>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    </body>
</html>