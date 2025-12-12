<?php
include "../config/database.php";

$id = $_GET['id'];
$query = mysqli_query($connection, "SELECT * FROM moods WHERE id='$id'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Mood</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">

<h2>Edit Mood</h2>

<form action="add.php" method="POST" onsubmit="return validateMoodForm()">
    <input type="hidden" name="id" value="<?= $data['id'] ?>">

    <label>Mood</label>
    <select name="mood">
        <option <?= ($data['mood']=='Happy')?'selected':'' ?>>Happy</option>
        <option <?= ($data['mood']=='Sad')?'selected':'' ?>>Sad</option>
        <option <?= ($data['mood']=='Angry')?'selected':'' ?>>Angry</option>
        <option <?= ($data['mood']=='Anxious')?'selected':'' ?>>Anxious</option>
        <option <?= ($data['mood']=='Calm')?'selected':'' ?>>Calm</option>
    </select>

    <label>Notes</label>
    <textarea name="note"><?= $data['note'] ?></textarea>

    <button type="submit" name="update">Update Mood</button>
</form>

</div>
</body>
</html>
