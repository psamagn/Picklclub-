<?php
session_start();

$_SESSION=[];

session_destroy();

header("Location: start.html");
exit;
?>