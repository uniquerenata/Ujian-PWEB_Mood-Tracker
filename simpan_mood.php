<?php
session_start();
include "config/database.php";

$user_id = $_SESSION['user_id'];
$mood    = $_POST['mood'];
$note    = $_POST['note'];

mysqli_query($connection, "INSERT INTO moods (user_id, mood, note, created_at) VALUES ('$user_id', '$mood', '$note', NOW())");

header("Location: index.php");
?>
