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

if(!empty($_POST['session_id'])) {
    $session_id=$_POST['session_id'];

    if(!ctype_digit($session_id)) {
        die("Invalid open play.");
    }

    $sql="SELECT * FROM OPEN_PLAY WHERE session_id=$session_id AND start_time > GETDATE()";
    $result=sqlsrv_query($connect, $sql);
    if($result==false) { die(print_r(sqlsrv_errors(), true)); }

    $play=sqlsrv_fetch_array($result);

    if(empty($play)) {
        die("Open play unavailable.");
    }

    $court_id=$play['court_id'];
    $available=$play['max_slots']-$play['current_slots'];

    $sql2="SELECT * FROM OPEN_BOOKINGS WHERE user_id=$user_id AND session_id=$session_id";
    $result2=sqlsrv_query($connect, $sql2);
    if($result2==false) { die(print_r(sqlsrv_errors(), true)); }

    $booking=sqlsrv_fetch_array($result2);

    if(!empty($_POST['join'])) {

        if(!empty($booking)) {
            die("You already joined this open play.");
        }

        if(empty($_POST['no_of_slots']) || !ctype_digit($_POST['no_of_slots'])) {
            die("Invalid number of slots.");
        }

        $slots=$_POST['no_of_slots'];

        if($slots<1 || $slots>$available) {
            die("Not enough available slots.");
        }

        $price=$play['price'] * $slots;

        $sql3="INSERT INTO OPEN_BOOKINGS (user_id, court_id, session_id, no_of_slots, price)
        VALUES ($user_id, $court_id, $session_id, $slots, $price)";
        $result3=sqlsrv_query($connect, $sql3);
        if($result3==false) { die(print_r(sqlsrv_errors(), true)); }

        $result4=sqlsrv_query($connect, $sql2);
        if($result4==false) { die(print_r(sqlsrv_errors(), true)); }

        $booking=sqlsrv_fetch_array($result4);
        if(empty($booking)) { die("Booking not found."); }

        $play_booking_id=$booking['play_booking_id'];

        $sql5="UPDATE OPEN_PLAY SET current_slots=current_slots+$slots WHERE session_id=$session_id";
        $result5=sqlsrv_query($connect, $sql5);
        if($result5==false) { die(print_r(sqlsrv_errors(), true)); }

        $sql6="INSERT INTO RECEIPT (user_id, amount, booking_id, play_boooking_id, paid_on)
        VALUES ($user_id, $price, NULL, $play_booking_id, GETDATE())";
        $result6=sqlsrv_query($connect, $sql6);
        if($result6==false) { die(print_r(sqlsrv_errors(), true)); }

    } else if(!empty($_POST['leave']) && !empty($booking)) {

        $slots=$booking['no_of_slots'];
        $play_booking_id=$booking['play_booking_id'];

        $sql7="DELETE FROM RECEIPT WHERE play_boooking_id=$play_booking_id AND user_id=$user_id";
        $result7=sqlsrv_query($connect, $sql7);
        if($result7==false) { die(print_r(sqlsrv_errors(), true)); }

        $sql8="DELETE FROM OPEN_BOOKINGS WHERE play_booking_id=$play_booking_id AND user_id=$user_id";
        $result8=sqlsrv_query($connect, $sql8);
        if($result8==false) { die(print_r(sqlsrv_errors(), true)); }

        $sql9="UPDATE OPEN_PLAY SET current_slots=current_slots-$slots WHERE session_id=$session_id";
        $result9=sqlsrv_query($connect, $sql9);
        if($result9==false) { die(print_r(sqlsrv_errors(), true)); }
    }

    header("Location: openplay.php");
    exit;
}

$sql10="SELECT OPEN_PLAY.*, COURTS.court_name FROM OPEN_PLAY, COURTS
WHERE OPEN_PLAY.court_id=COURTS.court_id AND OPEN_PLAY.start_time > GETDATE()
ORDER BY OPEN_PLAY.start_time";
$result10=sqlsrv_query($connect, $sql10);

if($result10==false) {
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

        <h1 class="openplay_text text-center mt-5 mb-5">View Open Plays</h1>

        <div class="container mt-5">

            <?php while($rows=sqlsrv_fetch_array($result10)) {

                $session_id=$rows['session_id'];
                $title=$rows['title'];
                $description=$rows['description'];
                $court_name=$rows['court_name'];
                $price=$rows['price'];
                $max_slots=$rows['max_slots'];
                $current_slots=$rows['current_slots'];
                $available=$max_slots-$current_slots;

                $date=$rows['start_time']->format('F d, Y');
                $start_time=$rows['start_time']->format('h:i A');
                $end_time=$rows['end_time']->format('h:i A');

                echo'
                <div class="card mb-3">
                    <div class="card-body">
                        <h3>'.$title.'</h3>
                        <p>'.$description.'</p>
                        <p>Date: '.$date.'</p>
                        <p>Court: '.$court_name.'</p>
                        <p>Time: '.$start_time.' - '.$end_time.'</p>
                        <p>Price per slot: Php '.$price.'</p>
                        <p>Available Slots: '.$available.'</p>
                        <hr>
                        <h5>Registered Players</h5>';

                $sql11="SELECT USERS.full_name, OPEN_BOOKINGS.user_id, OPEN_BOOKINGS.no_of_slots
                FROM OPEN_BOOKINGS, USERS
                WHERE OPEN_BOOKINGS.user_id=USERS.user_id AND session_id=$session_id";
                $result11=sqlsrv_query($connect, $sql11);

                if($result11==false) {
                    die(print_r(sqlsrv_errors(), true));
                }

                $joined=false;

                if(!sqlsrv_has_rows($result11)) {
                    echo "<p>No registered players.</p>";
                }

                while($players=sqlsrv_fetch_array($result11)) {

                    $name=$players['full_name'];
                    $slots=$players['no_of_slots'];
                    $player_id=$players['user_id'];

                    echo '<p>'.$name.' - '.$slots.' slot(s)</p>';

                    if($player_id==$user_id) {
                        $joined=true;
                    }
                }

                echo'
                <form method="POST" action="openplay.php">
                    <input type="hidden" name="session_id" value="'.$session_id.'">';

                if($joined==true) {
                    echo'
                    <button type="submit" name="leave" value="1" class="btn btn-danger">Leave Open Play</button>';

                } else if($available>0) {
                    echo'
                    <label>Number of slots</label>
                    <input type="number" name="no_of_slots" class="form-control" min="1" max="'.$available.'" value="1" required>
                    <button type="submit" name="join" value="1" class="btn btn-primary mt-3">Join Open Play</button>';

                } else {
                    echo "<p>Fully Booked</p>";

                }

                echo'
                </form>
                    </div>
                </div>';} ?>

        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js " integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    </body>
</html>