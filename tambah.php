<?php
require 'connection.php';

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];

    $sql = "INSERT INTO tasks (title, description) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$title, $description]);

    header("Location: index.php");
    exit(); 
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Task</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>➕ Tambah Task Baru</h2>

    <form method="POST" action="">
        <div style="margin-bottom: 15px;">
            <label for="title">Judul Task:</label><br>
            <input type="text" name="title" id="title" required style="width: 100%; padding: 8px; margin-top: 5px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="description">Deskripsi:</label><br>
            <textarea name="description" id="description" rows="4" style="width: 100%; padding: 8px; margin-top: 5px;"></textarea>
        </div>

        <button type="submit" name="submit" class="btn">Simpan Task</button>
        <a href="index.php" style="margin-left: 10px; color: #800000; text-decoration: none;">Batal</a>
    </form>
</div>

</body>
</html>