<?php
include "../config/database.php";

$id = $_GET['id'];

mysqli_query($connection, "DELETE FROM moods WHERE id='$id'");

header("Location: ../index.php");
?>
