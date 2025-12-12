<?php
include "../config/database.php";

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $mood = $_POST['mood'];
    $note = $_POST['note'];

    mysqli_query($connection, "UPDATE moods SET mood='$mood', note='$note' WHERE id='$id'");
}

header("Location: ../index.php");
?>
