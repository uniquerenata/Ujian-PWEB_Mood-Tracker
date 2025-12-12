<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

include "config/database.php";

// Ambil ID user
$username = $_SESSION['username'];
$getUser = mysqli_query($koneksi, "SELECT id FROM users WHERE username='$username'");
$userData = mysqli_fetch_assoc($getUser);
$user_id = $userData['id'];

// Ambil data mood user
$query = mysqli_query($koneksi, "SELECT * FROM moods WHERE user_id = '$user_id' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Mood Tracker</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f5f7fa;
        }
        h2 {
            margin-bottom: 5px;
        }
        .logout {
            margin-bottom: 20px;
            display: inline-block;
        }
        .box {
            width: 450px;
            padding: 20px;
            border-radius: 10px;
            background: white;
            box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
        }
        input, select, textarea, button {
            width: 100%;
            margin-top: 10px;
            padding: 10px;
        }
        button {
            background: #2563eb;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 6px;
        }
        table {
            margin-top: 30px;
            border-collapse: collapse;
            width: 100%;
            background: white;
            box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            border: 1px solid #eee;
            text-align: center;
        }
        th {
            background: #2563eb;
            color: white;
        }
    </style>
</head>
<body>

<h2>Halo, <?php echo $_SESSION['username']; ?> 👋</h2>
<a class="logout" href="logout.php">Logout</a>

<div class="box">
    <h3>Input Mood Hari Ini</h3>

    <form action="simpan_mood.php" method="POST">
        <label>Pilih Mood:</label>
        <select name="mood" required>
            <option value="">-- Pilih Mood --</option>
            <option value="Senang">😊 Senang</option>
            <option value="Sedih">😢 Sedih</option>
            <option value="Marah">😡 Marah</option>
            <option value="Cemas">😰 Cemas</option>
            <option value="Tenang">😌 Tenang</option>
        </select>

        <label>Catatan</label>
        <textarea name="note" placeholder="Ceritakan perasaanmu..."></textarea>

        <button type="submit" name="simpan">Simpan Mood</button>
    </form>
</div>

<h3>Riwayat Mood Kamu</h3>

<table>
    <tr>
        <th>No</th>
        <th>Mood</th>
        <th>Catatan</th>
        <th>Tanggal</th>
    </tr>

    <?php
    $no = 1;
    while ($data = mysqli_fetch_assoc($query)) {
        echo "<tr>
                <td>".$no++."</td>
                <td>".$data['mood']."</td>
                <td>".$data['note']."</td>
                <td>".$data['created_at']."</td>
              </tr>";
    }
    ?>
</table>

</body>
</html>
