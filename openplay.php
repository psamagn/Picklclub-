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

if(isset($_POST['session_id'])) {
    $session_id=$_POST['session_id'];

    $sql="SELECT * FROM OPEN_PLAY WHERE session_id=$session_id AND start_time > GETDATE()";
    $result=sqlsrv_query($connect, $sql);
    $play=sqlsrv_fetch_array($result);

    if(!$play) {
        die("Open play unavailable.");
    }

    $court_id=$play['court_id'];
    $available=$play['max_slots']-$play['current_slots'];

    $sql2="SELECT * FROM OPEN_BOOKINGS WHERE user_id=$user_id AND session_id=$session_id";
    $result2=sqlsrv_query($connect, $sql2);
    $booking=sqlsrv_fetch_array($result2);

    if(isset($_POST['join'])) {
        $slots=$_POST['no_of_slots'];
        $price=$play['price']*$slots;

        if($booking) {
            die("You already joined this open play.");
        }

        if($slots<1 || $slots>$available) {
            die("Not enough available slots.");
        }

        $sql3="INSERT INTO OPEN_BOOKINGS (user_id, court_id, session_id, no_of_slots, price) VALUES ($user_id, $court_id, $session_id, $slots, $price)";
        $result3=sqlsrv_query($connect, $sql3);
        if($result3==false) {
            die(print_r(sqlsrv_errors(), true));
        }

        $sql4="SELECT * FROM OPEN_BOOKINGS WHERE user_id=$user_id AND session_id=$session_id";
        $result4=sqlsrv_query($connect, $sql4);
        $newbooking=sqlsrv_fetch_array($result4);
        $play_booking_id=$newbooking['play_booking_id'];

        $sql5="UPDATE OPEN_PLAY SET current_slots=current_slots+$slots WHERE session_id=$session_id";
        $result5=sqlsrv_query($connect, $sql5);

        $sql6="INSERT INTO RECEIPT (user_id, amount, booking_id, play_boooking_id, paid_on) VALUES ($user_id, $price, NULL, $play_booking_id, GETDATE())";
        $result6=sqlsrv_query($connect, $sql6);
        if($result6==false) {
            die(print_r(sqlsrv_errors(), true));
        }
    }

    if(isset($_POST['leave']) && $booking) {
        $slots=$booking['no_of_slots'];
        $play_booking_id=$booking['play_booking_id'];

        $sql7="DELETE FROM RECEIPT WHERE play_boooking_id=$play_booking_id AND user_id=$user_id";
        $result7=sqlsrv_query($connect, $sql7);

        $sql8="DELETE FROM OPEN_BOOKINGS WHERE user_id=$user_id AND session_id=$session_id";
        $result8=sqlsrv_query($connect, $sql8);

        $sql9="UPDATE OPEN_PLAY SET current_slots=current_slots-$slots WHERE session_id=$session_id";
        $result9=sqlsrv_query($connect, $sql9);
    }

    header("Location: openplay.php");
    exit;
}

$sql10="SELECT OPEN_PLAY.*, COURTS.court_name FROM OPEN_PLAY, COURTS WHERE OPEN_PLAY.court_id=COURTS.court_id AND OPEN_PLAY.start_time > GETDATE() 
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

        <?php
        while($rows=sqlsrv_fetch_array($result10)) {
            $session_id=$rows['session_id'];
            $date=$rows['start_time']->format('F d, Y');
            $start_time=$rows['start_time']->format('h:i A');
            $end_time=$rows['end_time']->format('h:i A');
            $available=$rows['max_slots']-$rows['current_slots'];
        ?>

            <div class="card mb-3">
                <div class="card-body">
                    <h3><?php echo $rows['title']; ?></h3>
                    <p><?php echo $rows['description']; ?></p>
                    <p>Date: <?php echo $date; ?></p>
                    <p>Court: <?php echo $rows['court_name']; ?></p>
                    <p>Time: <?php echo $start_time." - ".$end_time; ?></p>
                    <p>Price per slot: Php <?php echo $rows['price']; ?></p>
                    <p>Available Slots: <?php echo $available; ?></p>
                    <hr>
                    <h5>Registered Players</h5>

                    <?php
                    $sql="SELECT USERS.full_name, OPEN_BOOKINGS.user_id, OPEN_BOOKINGS.no_of_slots
                          FROM OPEN_BOOKINGS
                          INNER JOIN USERS ON OPEN_BOOKINGS.user_id=USERS.user_id
                          WHERE session_id=$session_id";
                    $players=sqlsrv_query($connect, $sql);

                    $joined=false;
                    $count=0;

                    while($player=sqlsrv_fetch_array($players)) {
                        echo "<p>".$player['full_name']." - ".$player['no_of_slots']." slot(s)</p>";
                        $count++;

                        if($player['user_id']==$user_id) {
                            $joined=true;
                        }
                    }

                    if($count==0) {
                        echo "<p>No registered players.</p>";
                    }
                    ?>

                    <form method="POST" action="openplay.php">
                        <input type="hidden" name="session_id" value="<?php echo $session_id; ?>">

                        <?php if($joined) { ?>
                            <button type="submit" name="leave" value="1" class="btn btn-danger">Leave Open Play</button>
                        <?php } else if($available>0) { ?>
                            <label>Number of slots</label>
                            <input type="number" name="no_of_slots" class="form-control" min="1" max="<?php echo $available; ?>" value="1" required>
                            <button type="submit" name="join" value="1" class="btn btn-primary mt-3">Join Open Play</button>
                        <?php } else { ?>
                            <p>Fully Booked</p>
                        <?php } ?>
                    </form>
                </div>
            </div>

        <?php } ?>

        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js " integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    </body>
</html>