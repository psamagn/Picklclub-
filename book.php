<?php
session_start();

if(empty($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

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

$user_id=intval($_SESSION['user_id']);
$court_id=intval($_POST['court_id']);
$booking_date=$_POST['booking_date'];
$timeslot=$_POST['timeslot'];

$start=strtotime($booking_date." ".$timeslot);
$end=$start+3600;

$now=time();
$last_day=strtotime("+31 days");

if(!$start || $start<$now || $start>$last_day) {
    die("Invalid booking date or time.");
}
$booking_date=date('Y-m-d', $start);
$start_time=date('Y-m-d\TH:i:s', $start);
$end_time=date('Y-m-d\TH:i:s', $end);

$sql="SELECT * FROM COURTS WHERE court_id=$court_id";
$result=sqlsrv_query($connect, $sql);

if($result==false) {
    die(print_r(sqlsrv_errors(), true));
}

$court=sqlsrv_fetch_array($result);

if(!$court) {
    die("Court not found.");
}

$courtname=$court['court_name'];
$rate=$court['rate'];
$open_time=$court['start_time']->format('H:i:s');
$close_time=$court['end_time']->format('H:i:s');
$opening=strtotime($booking_date." ".$open_time);
$closing=strtotime($booking_date." ".$close_time);
$extra=($start-$opening)%3600;

if($start<$opening || $end>$closing || $extra!=0) {
    die("Invalid time slot.");
}

$sql2="SELECT * FROM COURT_BOOKINGS WHERE court_id=$court_id AND start_time < '$end_time' AND end_time > '$start_time'";
$result2=sqlsrv_query($connect, $sql2);

if($result2==false) {
    die(print_r(sqlsrv_errors(), true));
}

if(sqlsrv_has_rows($result2)) {
    die("Time slot already booked.");
}

$sql3="SELECT * FROM BLOCKOUT WHERE court_id=$court_id AND date='$booking_date'";
$result3=sqlsrv_query($connect, $sql3);

if($result3==false) {
    die(print_r(sqlsrv_errors(), true));
}

if(sqlsrv_has_rows($result3)) {
    die("Court is unavailable.");
}

$sql4="INSERT INTO COURT_BOOKINGS (court_id, acc_id, start_time, end_time)
VALUES ($court_id, $user_id, '$start_time', '$end_time')";
$result4=sqlsrv_query($connect, $sql4);

if($result4==false) {
    die(print_r(sqlsrv_errors(), true));
}

$sql6="SELECT booking_id FROM COURT_BOOKINGS WHERE court_id=$court_id AND acc_id=$user_id AND start_time='$start_time' AND end_time='$end_time'";
$result6=sqlsrv_query($connect, $sql6);

if($result6==false) {
    die(print_r(sqlsrv_errors(), true));
}

$bookingmade=sqlsrv_fetch_array($result6);

if(!$bookingmade) {
    die("Booking not found.");
}

$booking_id=$bookingmade['booking_id'];

if(!$bookingmade) {
    die("Booking failed.");
}

$booking_id=$bookingmade['booking_id'];

$sql5="INSERT INTO RECEIPT (user_id, amount, booking_id, paid_on) VALUES ($user_id, $rate, $booking_id, GETDATE())";
$result5=sqlsrv_query($connect, $sql5);

if($result5==false) {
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
        <div class="container text-center mt-5">
            <h1>Booking Successful!</h1>
            <h3><?php echo $courtname; ?></h3>
            <p>Date: <?php echo $booking_date; ?></p>
            <p>Time: <?php echo date('h:i A', $start)." - ".date('h:i A', $end); ?></p>
            <p>Price: Php <?php echo $rate; ?></p>
            <a href="userprofile.php" class="btn btn-primary">View My Bookings</a>
            <a href="courtpage.php" class="btn btn-primary">Return to Courts</a>
        </div>
    </body>
</html>