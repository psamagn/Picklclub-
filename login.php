<?php
session_start();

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

$email=str_replace("'", "''", $_POST['email']);
$pass=$_POST['pass'];

$sql="SELECT * FROM ADMINS WHERE email='$email'";
$result=sqlsrv_query($connect, $sql);
$rows=sqlsrv_fetch_array($result);

if($rows && $pass==$rows['pass']) {
    $_SESSION['admin_id']=$rows['admin_id'];
    header("Location: admin.php");
    exit;
}

$sql2="SELECT * FROM USERS WHERE email='$email'";
$result2=sqlsrv_query($connect, $sql2);
$rows2=sqlsrv_fetch_array($result2);

if($rows2 && $pass==$rows2['pass']) {
    $_SESSION['user_id']=$rows2['user_id'];
    header("Location: userprofile.php");
    exit;
}

echo "Incorrect email or password. <a href='login.html'>Try again</a>";
?>
