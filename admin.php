<?php
session_start();

if(empty($_SESSION['admin_id'])) {
    header("Location: login.html");
    exit;
}

$admin_id=$_SESSION['admin_id'];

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

$court_id=0;

if(isset($_GET['court_id'])) {
    $court_id=$_GET['court_id'];
}

$sql="SELECT * FROM COURTS WHERE court_id=$court_id AND admin_id=$admin_id";
$result=sqlsrv_query($connect, $sql);
$court=sqlsrv_fetch_array($result);

if(isset($_POST['action'])) {
    if(!$court) {
        die("Invalid court.");
    }

    if($_POST['action']=="save") {
        $id=$_POST['id'];
        $title=str_replace("'", "''", $_POST['title']);
        $description=str_replace("'", "''", $_POST['description']);
        $start=date('Y-m-d\TH:i:s', strtotime($_POST['start']));
        $end=date('Y-m-d\TH:i:s', strtotime($_POST['end']));
        $slots=$_POST['slots'];
        $price=$_POST['price'];

        if($end<=$start || $start<date('Y-m-d\TH:i:s')) {
            die("Invalid open play.");
        }

        if($id==0) {
            $sql2="INSERT INTO OPEN_PLAY (court_id, title, description, start_time, end_time, max_slots, current_slots, price) VALUES ($court_id, '$title', '$description', '$start', '$end', $slots, 0, $price)";
            $result2=sqlsrv_query($connect, $sql2);
        } else {
            $sql3="UPDATE OPEN_PLAY SET title='$title', description='$description', start_time='$start', end_time='$end', max_slots=$slots, price=$price WHERE session_id=$id AND court_id=$court_id AND current_slots=0";
            $result3=sqlsrv_query($connect, $sql3);
        }
    }

    if($_POST['action']=="delete") {
        $id=$_POST['id'];

        $sql4="DELETE FROM OPEN_PLAY WHERE session_id=$id AND court_id=$court_id AND current_slots=0";
        $result4=sqlsrv_query($connect, $sql4);
    }

    if($_POST['action']=="block") {
        $date=date('Y-m-d', strtotime($_POST['date']));
        $reason=str_replace("'", "''", $_POST['reason']);

        $sql5="INSERT INTO BLOCKOUT (court_id, date, description, admin_id) VALUES ($court_id, '$date', '$reason', $admin_id)";
        $result5=sqlsrv_query($connect, $sql5);
    }

    if($_POST['action']=="unblock") {
        $id=$_POST['id'];

        $sql6="DELETE FROM BLOCKOUT WHERE block_id=$id AND court_id=$court_id";
        $result6=sqlsrv_query($connect, $sql6);
    }

    if($_POST['action']=="cancel") {
        $id=$_POST['id'];

        $sql7="DELETE FROM RECEIPT WHERE booking_id=$id";
        $result7=sqlsrv_query($connect, $sql7);

        $sql8="DELETE FROM COURT_BOOKINGS WHERE booking_id=$id AND court_id=$court_id";
        $result8=sqlsrv_query($connect, $sql8);
    }

    header("Location: admin.php?court_id=$court_id");
    exit;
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
        <div class="container mt-5">

            <h1>Admin Dashboard</h1>
            <a href="logout.php">Logout</a>

            <form method="GET" class="my-3">
                <select name="court_id" required>
                    <?php
                    $sql9="SELECT * FROM COURTS WHERE admin_id=$admin_id";
                    $result9=sqlsrv_query($connect, $sql9);

                    while($rows=sqlsrv_fetch_array($result9)) {
                        echo "<option value='".$rows['court_id']."'>".$rows['court_name']."</option>";
                    }
                    ?>
                </select>
                <button>Select Court</button>
            </form>

            <?php if($court) { ?>

            <h2><?php echo $court['court_name']; ?></h2>

            <div class="card p-3 mb-3">
                <h3>Manage Open Plays</h3>

                <form method="POST">
                    <input type="number" name="id" value="0" min="0">
                    <input name="title" placeholder="Title" required>
                    <input name="description" placeholder="Description">

                    <p class="mt-3">
                        Start: <input type="datetime-local" name="start" required>
                        End: <input type="datetime-local" name="end" required>
                    </p>

                    <input type="number" name="slots" placeholder="Slots" min="1" required>
                    <input type="number" name="price" placeholder="Price" min="0" step="0.01" required>

                    <button name="action" value="save">Save</button>
                    <button name="action" value="delete" formnovalidate>Delete</button>
                </form>

                <p>Enter ID 0 to create. Enter an existing ID to edit or delete.</p>
                <hr>

                <?php
                $sql10="SELECT * FROM OPEN_PLAY WHERE court_id=$court_id AND start_time > GETDATE()";
                $result10=sqlsrv_query($connect, $sql10);

                while($rows=sqlsrv_fetch_array($result10)) {
                    echo "<p>ID: ".$rows['session_id']." | ".$rows['title']." | ".$rows['start_time']->format('M d, Y h:i A')." | ".$rows['current_slots']."/".$rows['max_slots']." slots</p>";
                }
                ?>
            </div>

            <div class="card p-3 mb-3">
                <h3>Blockout Dates</h3>

                <form method="POST">
                    <input type="date" name="date" required>
                    <input name="reason" placeholder="Reason" required>
                    <button name="action" value="block">Block</button>
                </form>

                <form method="POST" class="mt-3">
                    <input type="number" name="id" placeholder="Block ID" required>
                    <button name="action" value="unblock">Unblock</button>
                </form>

                <hr>

                <?php
                $sql11="SELECT * FROM BLOCKOUT WHERE court_id=$court_id";
                $result11=sqlsrv_query($connect, $sql11);

                while($rows=sqlsrv_fetch_array($result11)) {
                    echo "<p>ID: ".$rows['block_id']." | ".$rows['date']->format('M d, Y')." | ".$rows['description']."</p>";
                }
                ?>
            </div>

            <div class="card p-3 mb-3">
                <h3>Manage Court Rentals</h3>

                <form method="POST">
                    <input type="number" name="id" placeholder="Booking ID" required>
                    <button name="action" value="cancel">Cancel Booking</button>
                </form>

                <hr>

                <?php
                $sql12="SELECT COURT_BOOKINGS.*, USERS.full_name FROM COURT_BOOKINGS INNER JOIN USERS ON COURT_BOOKINGS.acc_id=USERS.user_id WHERE court_id=$court_id AND start_time > GETDATE()";
                $result12=sqlsrv_query($connect, $sql12);

                while($rows=sqlsrv_fetch_array($result12)) {
                    echo "<p>ID: ".$rows['booking_id']." | ".$rows['full_name']." | ".$rows['start_time']->format('M d, Y h:i A')." - ".$rows['end_time']->format('h:i A')."</p>";
                }
                ?>
            </div>

            <?php } ?>

        </div>
    </body>
</html>
