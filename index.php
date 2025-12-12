<?php 
session_start(); 
if (!isset($_SESSION['login'])) { 
    header("Location: login.php"); 
    exit; 
} 
include "config/database.php"; 

$user_id = $_SESSION['user_id']; 
$query = mysqli_query($connection, "SELECT * FROM moods WHERE user_id='$user_id' ORDER BY created_at DESC"); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Menyambungkan CSS -->
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <h3>Welcome, <?= $_SESSION['username'] ?></h3>
            <a href="logout.php" class="btn danger">Logout</a>
        </div>

        <h2>Record Your Mood</h2>

        <!-- Form untuk mencatat mood -->
        <form action="simpan_mood.php" method="POST" onsubmit="return validateMoodForm()">
            <label for="mood">Mood</label>
            <select name="mood" required>
                <option value="Happy">Happy</option>
                <option value="Sad">Sad</option>
                <option value="Angry">Angry</option>
                <option value="Anxious">Anxious</option>
                <option value="Calm">Calm</option>
            </select>

            <label for="note">Notes</label>
            <textarea name="note"></textarea>

            <button type="submit">Save Mood</button>
        </form>

        <h2>Your Mood History</h2>

        <!-- Tabel untuk menampilkan riwayat mood -->
        <table>
            <tr>
                <th>No</th>
                <th>Mood</th>
                <th>Notes</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>

            <?php $no = 1; while ($data = mysqli_fetch_assoc($query)) { ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $data['mood'] ?></td>
                <td><?= $data['note'] ?></td>
                <td><?= $data['created_at'] ?></td>
                <td class="action-btns">
                    <a href="mood/edit.php?id=<?= $data['id'] ?>" class="btn">Edit</a>
                    <a href="mood/delete.php?id=<?= $data['id'] ?>" class="btn danger" onclick="return confirmDelete()">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <!-- Validasi Form -->
    <script>
    function validateMoodForm() {
        var mood = document.querySelector('select[name="mood"]').value;
        if (!mood) {
            alert('Please select your mood.');
            return false;
        }
        return true;
    }

    function confirmDelete() {
        return confirm('Are you sure you want to delete this mood record?');
    }
    </script>
</body>
</html>
